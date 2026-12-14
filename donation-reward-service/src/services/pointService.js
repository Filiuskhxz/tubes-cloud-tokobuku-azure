const {
  sequelize,
  Member,
  PointHistory,
  MemberLevel,
  RewardBook,
  RewardRedemption,
  Donation,
} = require('../models');

function toNumber(value, fallback = 0) {
  const number = Number(value);
  return Number.isNaN(number) ? fallback : number;
}

function getUserPayload(user) {
  return {
    user_id: user.user_id || user.userId || user.id,
    name: user.name || user.donor_name || 'User',
    email: user.email || null,
  };
}

async function ensureMember(user) {
  const payload = getUserPayload(user);

  if (!payload.user_id) {
    throw new Error('user_id wajib dikirim.');
  }

  let member = await Member.findOne({
    where: { user_id: payload.user_id },
  });

  if (!member) {
    member = await Member.create({
      user_id: payload.user_id,
      name: payload.name,
      email: payload.email,
      total_points: 0,
    });
  } else {
    const updatePayload = {};

    if (payload.name && member.name !== payload.name) {
      updatePayload.name = payload.name;
    }

    if (payload.email && member.email !== payload.email) {
      updatePayload.email = payload.email;
    }

    if (Object.keys(updatePayload).length > 0) {
      await member.update(updatePayload);
    }
  }

  return member;
}

async function getLevels() {
  if (!MemberLevel) {
    return [];
  }

  return MemberLevel.findAll({
    order: [['min_points', 'ASC']],
  });
}

function resolveLevel(totalPoints, levels) {
  if (!levels || levels.length === 0) {
    return {
      currentLevel: {
        name: 'Bronze',
        min_points: 0,
        benefit: 'Poin normal dari setiap transaksi.',
      },
      nextLevel: null,
      pointsToNextLevel: 0,
      progressPercentage: 0,
    };
  }

  let currentLevel = levels[0];
  let nextLevel = null;

  for (let i = 0; i < levels.length; i += 1) {
    const levelMinPoint = toNumber(levels[i].min_points);

    if (totalPoints >= levelMinPoint) {
      currentLevel = levels[i];
      nextLevel = levels[i + 1] || null;
    }
  }

  let pointsToNextLevel = 0;
  let progressPercentage = 100;

  if (nextLevel) {
    const currentMin = toNumber(currentLevel.min_points);
    const nextMin = toNumber(nextLevel.min_points);
    const range = Math.max(nextMin - currentMin, 1);
    const currentProgress = Math.max(totalPoints - currentMin, 0);

    pointsToNextLevel = Math.max(nextMin - totalPoints, 0);
    progressPercentage = Math.min(Math.round((currentProgress / range) * 100), 100);
  }

  return {
    currentLevel,
    nextLevel,
    pointsToNextLevel,
    progressPercentage,
  };
}

function formatHistory(history) {
  return {
    id: history.id,
    source: history.source || '-',
    type: history.type || 'earn',
    description: history.description || '-',
    points: toNumber(history.points),
    created_at: history.created_at || history.createdAt,
  };
}

async function getMemberPointSummary(user) {
  const member = await ensureMember(user);

  const totalPoints = toNumber(member.total_points);

  const levels = await getLevels();
  const levelInfo = resolveLevel(totalPoints, levels);

  let allHistories = [];
  let recentHistories = [];

  if (PointHistory) {
    // Semua histori untuk kalkulasi stats yang akurat
    allHistories = await PointHistory.findAll({
      where: { user_id: member.user_id },
    });

    // 20 terakhir untuk ditampilkan
    recentHistories = await PointHistory.findAll({
      where: { user_id: member.user_id },
      order: [['created_at', 'DESC']],
      limit: 20,
    });
  }

  const formattedHistories = recentHistories.map(formatHistory);

  // Stats dihitung dari SEMUA histori, bukan cuma 20
  const pointsFromPurchase = allHistories
    .filter((h) => h.source === 'purchase')
    .reduce((sum, h) => sum + Math.max(toNumber(h.points), 0), 0);

  const pointsFromDonation = allHistories
    .filter((h) => h.source === 'donation')
    .reduce((sum, h) => sum + Math.max(toNumber(h.points), 0), 0);

  const redeemedPoints = allHistories
    .filter((h) => h.source === 'reward')
    .reduce((sum, h) => sum + Math.abs(Math.min(toNumber(h.points), 0)), 0);

  return {
    total_points: totalPoints,
    member_level: levelInfo.currentLevel.name || 'Bronze',
    next_level: levelInfo.nextLevel ? levelInfo.nextLevel.name : null,
    current_level_benefit:
      levelInfo.currentLevel.benefit || 'Poin normal dari setiap transaksi.',
    points_to_next_level: levelInfo.pointsToNextLevel,
    progress_percentage: levelInfo.progressPercentage,
    stats: {
      points_from_purchase: pointsFromPurchase,
      points_from_donation: pointsFromDonation,
      redeemed_points: redeemedPoints,
    },
    histories: formattedHistories,
  };
}

async function getRewardBooks() {
  if (!RewardBook) {
    return [];
  }

  const books = await RewardBook.findAll({
    order: [['required_points', 'ASC']],
  });

  return books.map((book) => ({
    id: book.id,
    title: book.title || book.name || book.book_title,
    author: book.author || '-',
    required_points: toNumber(book.required_points ?? book.requiredPoints),
    stock: toNumber(book.stock),
    image_url: book.image_url || book.image || null,
    description: book.description || null,
    created_at: book.created_at || book.createdAt,
  }));
}

async function redeemReward(user, rewardBookId) {
  const transaction = await sequelize.transaction();

  try {
    const member = await ensureMember(user);

    const rewardBook = await RewardBook.findByPk(rewardBookId, {
      transaction,
      lock: transaction.LOCK.UPDATE,
    });

    if (!rewardBook) {
      await transaction.rollback();
      return {
        success: false,
        message: 'Reward book tidak ditemukan.',
      };
    }

    const totalPoints = toNumber(member.total_points);
    const requiredPoints = toNumber(rewardBook.required_points);
    const stock = toNumber(rewardBook.stock);

    if (stock <= 0) {
      await transaction.rollback();
      return {
        success: false,
        message: 'Stok reward sudah habis.',
      };
    }

    if (totalPoints < requiredPoints) {
      await transaction.rollback();
      return {
        success: false,
        message: 'Poin kamu belum cukup untuk menukar reward ini.',
      };
    }

    await member.update(
      { total_points: totalPoints - requiredPoints },
      { transaction }
    );

    await rewardBook.update(
      { stock: stock - 1 },
      { transaction }
    );

    if (RewardRedemption) {
      await RewardRedemption.create(
        {
          member_id: member.id,
          user_id: member.user_id,
          reward_book_id: rewardBook.id,
          points_used: requiredPoints,
          status: 'success',
        },
        { transaction }
      );
    }

    if (PointHistory) {
      await PointHistory.create(
        {
          member_id: member.id,
          user_id: member.user_id,
          source: 'reward',
          type: 'redeem',
          points: requiredPoints * -1,
          description: `Menukar reward buku: ${rewardBook.title || rewardBook.name}`,
        },
        { transaction }
      );
    }

    await transaction.commit();

    return {
      success: true,
      message: 'Reward berhasil ditukar.',
    };
  } catch (error) {
    await transaction.rollback();

    return {
      success: false,
      message: error.message,
    };
  }
}

function calculateDonationPoints(payload) {
  let points = 10;

  const category = String(payload.category || '').toLowerCase();
  const condition = String(payload.condition || '').toLowerCase();
  const quantity = Math.max(toNumber(payload.quantity, 1), 1);

  if (category.includes('pelajaran')) {
    points = 15;
  }

  if (condition.includes('sangat baik')) {
    points += 5;
  }

  return points * quantity;
}

async function createDonation(user, payload) {
  const userPayload = getUserPayload(user);
  const member = await ensureMember(user);
  const estimatedPoints = calculateDonationPoints(payload);

  const donation = await Donation.create({
    member_id: member.id,
    user_id: userPayload.user_id,
    donor_name: userPayload.name,
    email: userPayload.email,
    book_title: payload.book_title || payload.title,
    category: payload.category,
    condition: payload.condition,
    quantity: payload.quantity || 1,
    address: payload.address || null,
    description: payload.description || null,
    status: 'pending',
    points_awarded: estimatedPoints,
  });

  return {
    success: true,
    message: 'Donasi berhasil dikirim dan menunggu persetujuan admin.',
    data: donation,
  };
}

async function getUserDonations(user) {
  const userPayload = getUserPayload(user);

  if (!Donation) {
    return [];
  }

  const donations = await Donation.findAll({
    where: { user_id: userPayload.user_id },
    order: [['created_at', 'DESC']],
  });

  return donations.map((donation) => ({
    id: donation.id,
    book_title: donation.book_title,
    category: donation.category,
    condition: donation.condition,
    quantity: donation.quantity,
    status: donation.status || 'pending',
    points_awarded: toNumber(donation.points_awarded),
    address: donation.address,
    description: donation.description,
    created_at: donation.created_at || donation.createdAt,
  }));
}

async function updateMemberLevel(member, transaction = null) {
  const levels = await getLevels();

  if (!levels || levels.length === 0) return member;

  let newLevel = levels[0];

  for (let i = 0; i < levels.length; i += 1) {
    if (member.total_points >= toNumber(levels[i].min_points)) {
      newLevel = levels[i];
    }
  }

  if (member.member_level_id !== newLevel.id) {
    await member.update(
      { member_level_id: newLevel.id },
      { transaction }
    );
  }

  return Member.findOne({
    where: { id: member.id },
    include: [{ model: MemberLevel, as: 'level' }],
    transaction,
  });
}
module.exports = {
  ensureMember,
  updateMemberLevel,
  getMemberPointSummary,
  getRewardBooks,
  redeemReward,
  createDonation,
  getUserDonations,
};