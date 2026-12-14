const {
  sequelize,
  Member,
  MemberLevel,
  PointHistory,
  Donation,
} = require('../models');

const {
  ensureMember,
  updateMemberLevel,
} = require('./pointService');

function calculateDonationPoints(donation) {
  let basePoints = 10;

  const category = donation.category.toLowerCase();
  const condition = donation.condition.toLowerCase();

  if (category.includes('pelajaran')) {
    basePoints = 15;
  }

  if (category.includes('langka') || category.includes('berkualitas')) {
    basePoints = 25;
  }

  let bonusPoints = 0;

  if (condition.includes('sangat baik')) {
    bonusPoints = 5;
  }

  return (basePoints + bonusPoints) * donation.quantity;
}

async function createDonation(payload) {
  const {
    user_id,
    name,
    email,
    donor_name,
    book_title,
    category,
    condition,
    quantity,
    description,
    address,
  } = payload;

  const member = await ensureMember({
    user_id,
    name,
    email,
  });

  const donation = await Donation.create({
    member_id: member.id,
    user_id,
    donor_name: donor_name || name,
    book_title,
    category,
    condition,
    quantity: quantity || 1,
    description,
    address,
    status: 'pending',
    points_awarded: 0,
  });

  return donation;
}

async function getUserDonations(userId) {
  const donations = await Donation.findAll({
    where: {
      user_id: userId,
    },
    order: [['created_at', 'DESC']],
  });

  return donations;
}

async function getAllDonations() {
  const donations = await Donation.findAll({
    order: [['created_at', 'DESC']],
  });

  return donations;
}

async function approveDonation(donationId) {
  return sequelize.transaction(async (transaction) => {
    const donation = await Donation.findByPk(donationId, { transaction });

    if (!donation) throw new Error('Donasi tidak ditemukan');
    if (donation.status === 'approved') throw new Error('Donasi sudah pernah di-approve');
    if (donation.status === 'rejected') throw new Error('Donasi yang sudah ditolak tidak bisa di-approve');

    const points = calculateDonationPoints(donation);

    donation.status = 'approved';
    donation.points_awarded = points;
    await donation.save({ transaction });

    const member = await Member.findOne({
      where: { user_id: donation.user_id },
      include: [{ model: MemberLevel, as: 'level' }],
      transaction,
    });

    if (!member) throw new Error('Member tidak ditemukan');

    member.total_points += points;
    await member.save({ transaction });

    await PointHistory.create({
      member_id: member.id,
      user_id: member.user_id,    // ← ambil dari member, bukan donation
      source: 'donation',
      reference_id: String(donation.id),
      type: 'earn',               // ← pastikan tidak null
      points,
      description: `Poin dari donasi buku ${donation.book_title}`,
    }, { transaction });

    const updatedMember = await updateMemberLevel(member, transaction);

    return {
      donation,
      points_added: points,
      member: updatedMember,
    };
  });
}

async function rejectDonation(donationId) {
  const donation = await Donation.findByPk(donationId);

  if (!donation) {
    throw new Error('Donasi tidak ditemukan');
  }

  if (donation.status === 'approved') {
    throw new Error('Donasi yang sudah approved tidak bisa ditolak');
  }

  donation.status = 'rejected';
  donation.points_awarded = 0;
  await donation.save();

  return donation;
}


module.exports = {
  createDonation,
  getUserDonations,
  getAllDonations,
  approveDonation,
  rejectDonation,
};