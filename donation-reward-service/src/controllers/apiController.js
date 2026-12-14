const {
  createDonation,
  getUserDonations,
  getAllDonations,
  approveDonation,
  rejectDonation,
} = require('../services/donationService');

const {
  addPurchasePoints,
  getMemberPointSummary,
  getRewardBooks,
  redeemReward,
} = require('../services/pointService');

function checkApiKey(req) {
  const expectedKey = String(
    process.env.SERVICE_API_KEY ||
    process.env.REWARD_SERVICE_API_KEY ||
    process.env.LITERAPLUS_INTERNAL_API_KEY ||
    'tokobuku-secret-key'
  ).trim().replace(/\r/g, '');

  const rawKey = String(
    req.header('X-API-KEY') ||
    req.header('x-api-key') ||
    req.header('X-Reward-Service-Key') ||
    req.header('x-reward-service-key') ||
    req.header('X-LiteraPlus-Key') ||
    req.header('x-literaplus-key') ||
    req.header('Authorization')?.replace('Bearer ', '') ||
    req.query.api_key ||
    ''
  );

  const incomingKey = rawKey.split(',')[0].trim().replace(/\r/g, '');

  console.log('Expected:', JSON.stringify(expectedKey));
  console.log('Incoming:', JSON.stringify(incomingKey));
  console.log('Match:', incomingKey === expectedKey);

  return incomingKey === expectedKey;
}

async function addPointsFromPurchase(req, res) {
  try {
    if (!checkApiKey(req)) {
      return res.status(401).json({ success: false, message: 'Unauthorized API key' });
    }

    const { user_id, name, email, order_id, invoice_number, total_amount } = req.body;

    if (!user_id || !total_amount || (!order_id && !invoice_number)) {
      return res.status(422).json({
        success: false,
        message: 'user_id, total_amount, dan order_id/invoice_number wajib diisi',
      });
    }

    const result = await addPurchasePoints({
      user_id: Number(user_id),
      name,
      email,
      order_id,
      invoice_number,
      total_amount: Number(total_amount),
    });

    return res.json({
      success: true,
      message: result.duplicate
        ? 'Poin pembelian sudah pernah diproses'
        : 'Poin berhasil ditambahkan dari pembelian',
      data: {
        user_id: Number(user_id),
        points_added: result.points_added,
        total_points: result.member ? result.member.total_points : 0,
        member_level: result.member && result.member.level
          ? result.member.level.name
          : result.member_level || 'Bronze',
      },
    });
  } catch (error) {
    return res.status(500).json({ success: false, message: error.message });
  }
}

async function getUserPoints(req, res) {
  try {
    if (!checkApiKey(req)) {
      return res.status(401).json({ success: false, message: 'Unauthorized API key' });
    }

    const userId = Number(req.params.userId || req.query.user_id || 0);
    const { name, email } = req.query;

    if (!userId && !email) {
      return res.status(422).json({ success: false, message: 'user_id atau email wajib diisi' });
    }

    const payload = {
      user_id: userId || null,
      name,
      email,
    };

    const data = await getMemberPointSummary(payload);

    return res.json({ success: true, message: 'Data poin berhasil diambil', data });
  } catch (error) {
    console.error('getUserPoints error:', error);
    return res.status(500).json({ success: false, message: error.message });
  }
}

async function getRewardBookList(req, res) {
  try {
    if (!checkApiKey(req)) {
      return res.status(401).json({ success: false, message: 'Unauthorized API key' });
    }

    const rewardBooks = await getRewardBooks();

    return res.json({
      success: true,
      message: 'Data reward book berhasil diambil',
      data: rewardBooks,
    });
  } catch (error) {
    return res.status(500).json({ success: false, message: error.message });
  }
}

async function redeemUserReward(req, res) {
  try {
    if (!checkApiKey(req)) {
      return res.status(401).json({ success: false, message: 'Unauthorized API key' });
    }

    const { user_id, name, email, reward_book_id } = req.body;

    console.log('REDEEM BODY:', req.body);

    if (!user_id || !reward_book_id) {
      return res.status(422).json({
        success: false,
        message: 'user_id dan reward_book_id wajib diisi',
      });
    }

    // FIX: pisah user object dan rewardBookId sebagai dua parameter terpisah
    const result = await redeemReward(
      { user_id: Number(user_id), name, email },
      Number(reward_book_id)
    );

    if (!result.success) {
      return res.status(400).json(result);
    }

    return res.json({
      success: true,
      message: result.message || 'Reward berhasil ditukar',
      data: result.data,
    });
  } catch (error) {
    console.error('redeemUserReward error:', error);
    return res.status(400).json({ success: false, message: error.message });
  }
}

async function createUserDonation(req, res) {
  try {
    if (!checkApiKey(req)) {
      return res.status(401).json({ success: false, message: 'Unauthorized API key' });
    }

    const {
      user_id, name, email, donor_name,
      book_title, category, condition,
      quantity, description, address,
    } = req.body;

    if (!user_id || !book_title || !category || !condition || !quantity) {
      return res.status(422).json({
        success: false,
        message: 'user_id, book_title, category, condition, dan quantity wajib diisi',
      });
    }

    const donation = await createDonation({
      user_id: Number(user_id),
      name,
      email,
      donor_name,
      book_title,
      category,
      condition,
      quantity: Number(quantity),
      description,
      address,
    });

    return res.json({
      success: true,
      message: 'Donasi berhasil diajukan dan menunggu approval admin',
      data: donation,
    });
  } catch (error) {
    return res.status(500).json({ success: false, message: error.message });
  }
}

async function getUserDonationList(req, res) {
  try {
    if (!checkApiKey(req)) {
      return res.status(401).json({ success: false, message: 'Unauthorized API key' });
    }

    const userId = Number(req.params.userId || req.query.user_id);

    if (!userId) {
      return res.status(422).json({ success: false, message: 'user_id wajib diisi' });
    }

    const donations = await getUserDonations(userId);

    return res.json({
      success: true,
      message: 'Data donasi user berhasil diambil',
      data: donations,
    });
  } catch (error) {
    return res.status(500).json({ success: false, message: error.message });
  }
}

async function getAdminDonationList(req, res) {
  try {
    if (!checkApiKey(req)) {
      return res.status(401).json({ success: false, message: 'Unauthorized API key' });
    }

    const donations = await getAllDonations();

    return res.json({
      success: true,
      message: 'Data semua donasi berhasil diambil',
      data: donations,
    });
  } catch (error) {
    return res.status(500).json({ success: false, message: error.message });
  }
}

async function approveUserDonation(req, res) {
  try {
    if (!checkApiKey(req)) {
      return res.status(401).json({ success: false, message: 'Unauthorized API key' });
    }

    const result = await approveDonation(Number(req.params.id));

    return res.json({
      success: true,
      message: 'Donasi berhasil di-approve dan poin sudah ditambahkan',
      data: {
        donation_id: result.donation.id,
        points_added: result.points_added,
        total_points: result.member.total_points,
        member_level: result.member.level ? result.member.level.name : 'Bronze',
      },
    });
  } catch (error) {
    return res.status(400).json({ success: false, message: error.message });
  }
}

async function rejectUserDonation(req, res) {
  try {
    if (!checkApiKey(req)) {
      return res.status(401).json({ success: false, message: 'Unauthorized API key' });
    }

    const donation = await rejectDonation(Number(req.params.id));

    return res.json({
      success: true,
      message: 'Donasi berhasil ditolak',
      data: donation,
    });
  } catch (error) {
    return res.status(400).json({ success: false, message: error.message });
  }
}

module.exports = {
  addPointsFromPurchase,
  getUserPoints,
  getRewardBookList,
  redeemUserReward,
  checkApiKey,
  createUserDonation,
  getUserDonationList,
  getAdminDonationList,
  approveUserDonation,
  rejectUserDonation,
};