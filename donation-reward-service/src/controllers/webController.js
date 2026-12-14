const {
  getRewardBooks,
  redeemReward,
} = require('../services/pointService');

const {
  createDonation,
  getUserDonations,
  getAllDonations,
  approveDonation: approveDonationService,
  rejectDonation: rejectDonationService,
} = require('../services/donationService');

const {
  Member,
  PointHistory,
} = require('../models');

function getAuthUser(req) {
  const member = req.session.member;

  if (!member) {
    return null;
  }

  return {
    id: member.id,
    user_id: member.user_id,
    name: member.name,
    email: member.email,
    role: member.role || 'user',
  };
}

function buildUserQuery(user) {
  return new URLSearchParams({
    user_id: user.user_id || user.id || '',
    name: user.name || '',
    email: user.email || '',
  }).toString();
}

function toPlain(data) {
  if (!data) return data;
  if (typeof data.get === 'function') return data.get({ plain: true });
  return data;
}

function normalizeDonation(donation) {
  const item = toPlain(donation);

  return {
    id: item.id,
    donor_name: item.donor_name || item.member?.name || item.name || '-',
    user_id: item.user_id || item.member?.user_id || item.member_id || '-',
    book_title: item.book_title || item.title || '-',
    category: item.category || '-',
    condition: item.condition || '-',
    quantity: Number(item.quantity || 1),
    status: item.status || 'pending',
    points_awarded: Number(item.points_awarded || item.points || 0),
    created_at: item.created_at || item.createdAt || null,
  };
}

async function findMemberByUser(user) {
  if (!user) return null;

  let member = null;

  if (user.email) {
    member = await Member.findOne({
      where: {
        email: user.email,
      },
    });
  }

  if (!member && user.user_id) {
    member = await Member.findOne({
      where: {
        user_id: user.user_id,
      },
    });
  }

  if (!member && user.id) {
    member = await Member.findByPk(user.id);
  }

  return member;
}

async function getMemberHistories(memberId) {
  try {
    return await PointHistory.findAll({
      where: {
        member_id: memberId,
      },
      order: [['created_at', 'DESC']],
    });
  } catch (error) {
    try {
      return await PointHistory.findAll({
        where: {
          member_id: memberId,
        },
        order: [['createdAt', 'DESC']],
      });
    } catch (fallbackError) {
      return await PointHistory.findAll({
        where: {
          member_id: memberId,
        },
      });
    }
  }
}

function calculateLevel(totalPoints) {
  let memberLevel = 'Bronze';
  let nextLevel = 'Silver';
  let currentBenefit = 'Poin normal dari setiap transaksi';
  let pointsToNextLevel = Math.max(0, 100 - totalPoints);
  let progressPercentage = Math.min(100, Math.round((totalPoints / 100) * 100));

  if (totalPoints >= 500) {
    memberLevel = 'Platinum';
    nextLevel = '-';
    currentBenefit = 'Benefit tertinggi member LiteraPlus';
    pointsToNextLevel = 0;
    progressPercentage = 100;
  } else if (totalPoints >= 250) {
    memberLevel = 'Gold';
    nextLevel = 'Platinum';
    currentBenefit = 'Benefit Gold untuk penukaran reward';
    pointsToNextLevel = Math.max(0, 500 - totalPoints);
    progressPercentage = Math.min(100, Math.round((totalPoints / 500) * 100));
  } else if (totalPoints >= 100) {
    memberLevel = 'Silver';
    nextLevel = 'Gold';
    currentBenefit = 'Benefit Silver untuk aktivitas reward';
    pointsToNextLevel = Math.max(0, 250 - totalPoints);
    progressPercentage = Math.min(100, Math.round((totalPoints / 250) * 100));
  }

  return {
    memberLevel,
    nextLevel,
    currentBenefit,
    pointsToNextLevel,
    progressPercentage,
  };
}

async function buildPointSummary(user) {
  const member = await findMemberByUser(user);

  if (!member) {
    return {
      total_points: 0,
      member_level: 'Bronze',
      next_level: 'Silver',
      current_level_benefit: 'Poin normal dari setiap transaksi',
      points_to_next_level: 100,
      progress_percentage: 0,
      stats: {
        points_from_purchase: 0,
        points_from_donation: 0,
        redeemed_points: 0,
      },
      histories: [],
    };
  }

  const plainMember = toPlain(member);
  const historiesData = await getMemberHistories(plainMember.id);
  const histories = historiesData.map((item) => toPlain(item));

  const pointsFromPurchase = histories
    .filter((item) => item.source === 'purchase')
    .reduce((sum, item) => sum + Number(item.points || 0), 0);

  const pointsFromDonation = histories
    .filter((item) => item.source === 'donation')
    .reduce((sum, item) => sum + Number(item.points || 0), 0);

  const redeemedPoints = histories
    .filter((item) => ['redeem', 'redemption', 'reward'].includes(item.source))
    .reduce((sum, item) => sum + Math.abs(Number(item.points || 0)), 0);

  const calculatedPoints = pointsFromPurchase + pointsFromDonation - redeemedPoints;

  const totalPoints = Number(
    plainMember.total_points ??
    plainMember.points ??
    calculatedPoints ??
    0
  );

  const level = calculateLevel(totalPoints);

  return {
    member_id: plainMember.id,
    user_id: plainMember.user_id,
    name: plainMember.name,
    email: plainMember.email,

    total_points: totalPoints,
    totalPoints,

    member_level: level.memberLevel,
    memberLevel: level.memberLevel,

    next_level: level.nextLevel,
    nextLevel: level.nextLevel,

    current_level_benefit: level.currentBenefit,
    currentLevelBenefit: level.currentBenefit,

    points_to_next_level: level.pointsToNextLevel,
    pointsToNextLevel: level.pointsToNextLevel,

    progress_percentage: level.progressPercentage,
    progressPercentage: level.progressPercentage,

    stats: {
      points_from_purchase: pointsFromPurchase,
      points_from_donation: pointsFromDonation,
      redeemed_points: redeemedPoints,
    },

    histories,
  };
}

async function dashboardPage(req, res) {
  try {
    const user = getAuthUser(req);

    if (!user) {
      return res.redirect('/login');
    }

    const pointData = await buildPointSummary(user);

    return res.render('dashboard', {
      title: 'Poin Saya',
      user,
      authMember: user,
      userQuery: buildUserQuery(user),

      // dua-duanya dikirim biar view aman
      data: pointData,
      pointData,

      success: req.query.success || null,
      error: req.query.error || null,
    });
  } catch (error) {
    return res.status(500).send(error.message);
  }
}

async function donationsPage(req, res) {
  try {
    const user = getAuthUser(req);

    if (!user) {
      return res.redirect('/login');
    }

    const donations = await getUserDonations(user.user_id);

    return res.render('donations', {
      title: 'Donasi Buku',
      user,
      authMember: user,
      userQuery: buildUserQuery(user),
      donations,
      success: req.query.success || null,
      error: req.query.error || null,
    });
  } catch (error) {
    return res.status(500).send(error.message);
  }
}

async function storeDonation(req, res) {
  try {
    const user = getAuthUser(req);

    if (!user) {
      return res.redirect('/login');
    }

    await createDonation({
      user_id: user.user_id,
      name: user.name,
      email: user.email,
      donor_name: user.name,
      book_title: req.body.book_title,
      category: req.body.category,
      condition: req.body.condition,
      quantity: Number(req.body.quantity || 1),
      description: req.body.description,
      address: req.body.address,
    });

    return res.redirect('/donations?success=Donasi berhasil diajukan dan menunggu approval admin.');
  } catch (error) {
    return res.redirect(`/donations?error=${encodeURIComponent(error.message)}`);
  }
}

async function rewardsPage(req, res) {
  try {
    const user = getAuthUser(req);

    if (!user) {
      return res.redirect('/login');
    }

    const pointData = await buildPointSummary(user);
    const rewardBooks = await getRewardBooks();

    return res.render('rewards', {
      title: 'Reward Exchange',
      user,
      authMember: user,
      userQuery: buildUserQuery(user),

      // dua-duanya dikirim biar view aman
      data: pointData,
      pointData,

      rewardBooks,
      success: req.query.success || null,
      error: req.query.error || null,
    });
  } catch (error) {
    return res.status(500).send(error.message);
  }
}

async function redeemRewardController(req, res) {
  try {
    const user = getAuthUser(req);

    if (!user) {
      return res.redirect('/login');
    }

    const result = await redeemReward({
      user_id: user.user_id,
      name: user.name,
      email: user.email,
      reward_book_id: Number(req.body.reward_book_id),
    });

    if (!result.success) {
      return res.redirect(`/rewards?error=${encodeURIComponent(result.message)}`);
    }

    return res.redirect('/rewards?success=Reward berhasil ditukar.');
  } catch (error) {
    return res.redirect(`/rewards?error=${encodeURIComponent(error.message)}`);
  }
}

async function adminDashboardPage(req, res) {
  try {
    const user = getAuthUser(req);

    if (!user) {
      return res.redirect('/login');
    }

    const rawDonations = await getAllDonations();
    const donations = rawDonations.map(normalizeDonation);

    const rewardBooks = await getRewardBooks();

    const totalDonations = donations.length;
    const pendingDonations = donations.filter((item) => item.status === 'pending').length;
    const approvedDonations = donations.filter((item) => item.status === 'approved').length;
    const rejectedDonations = donations.filter((item) => item.status === 'rejected').length;
    const totalPointsAwarded = donations
      .filter((item) => item.status === 'approved')
      .reduce((sum, item) => sum + Number(item.points_awarded || 0), 0);

    const recentDonations = donations.slice(0, 5);

    return res.render('admin-dashboard', {
      title: 'Admin Dashboard',
      user,
      authMember: user,
      userQuery: buildUserQuery(user),
      stats: {
        totalDonations,
        pendingDonations,
        approvedDonations,
        rejectedDonations,
        totalPointsAwarded,
        totalRewardBooks: rewardBooks.length,
      },
      recentDonations,
      success: req.query.success || null,
      error: req.query.error || null,
    });
  } catch (error) {
    return res.status(500).send(error.message);
  }
}

async function adminDonationsPage(req, res) {
  try {
    const user = getAuthUser(req);

    if (!user) {
      return res.redirect('/login');
    }

    const rawDonations = await getAllDonations();
    const donations = rawDonations.map(normalizeDonation);

    return res.render('admin-donations', {
      title: 'Admin Donasi',
      user,
      authMember: user,
      userQuery: buildUserQuery(user),
      donations,
      success: req.query.success || null,
      error: req.query.error || null,
    });
  } catch (error) {
    return res.status(500).send(error.message);
  }
}

async function approveDonation(req, res) {
  try {
    await approveDonationService(Number(req.params.id));

    return res.redirect('/admin/donations?success=Donasi berhasil di-approve dan poin sudah ditambahkan.');
  } catch (error) {
    return res.redirect(`/admin/donations?error=${encodeURIComponent(error.message)}`);
  }
}

async function rejectDonation(req, res) {
  try {
    await rejectDonationService(Number(req.params.id));

    return res.redirect('/admin/donations?success=Donasi berhasil ditolak.');
  } catch (error) {
    return res.redirect(`/admin/donations?error=${encodeURIComponent(error.message)}`);
  }
}

module.exports = {
  dashboardPage,
  donationsPage,
  storeDonation,
  rewardsPage,
  redeemReward: redeemRewardController,
  adminDashboardPage,
  adminDonationsPage,
  approveDonation,
  rejectDonation,
};