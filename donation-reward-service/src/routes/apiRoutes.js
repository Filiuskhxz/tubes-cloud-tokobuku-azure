const express = require('express');
const router = express.Router();

const {
  addPointsFromPurchase,
  getUserPoints,
  getRewardBookList,
  redeemUserReward,
  createUserDonation,
  getUserDonationList,
  getAdminDonationList,
  approveUserDonation,
  rejectUserDonation,
} = require('../controllers/apiController');

// ===============================
// POINTS API
// ===============================
router.get('/users/:userId/points', getUserPoints);
router.post('/points/purchase', addPointsFromPurchase);

// ===============================
// REWARD API
// ===============================
router.get('/reward-books', getRewardBookList);
router.post('/rewards/redeem', redeemUserReward);

// ===============================
// DONATION API
// ===============================
router.post('/donations', createUserDonation);

// Endpoint utama untuk riwayat donasi user
router.get('/users/:userId/donations', getUserDonationList);

// Endpoint fallback kalau Laravel hit /api/donations?user_id=1
router.get('/donations', getUserDonationList);

// ===============================
// ADMIN DONATION API
// ===============================
// router.get('/admin/donations', getAdminDonationList);
// router.post('/admin/donations/:id/approve', approveUserDonation);
// router.post('/admin/donations/:id/reject', rejectUserDonation);

module.exports = router;