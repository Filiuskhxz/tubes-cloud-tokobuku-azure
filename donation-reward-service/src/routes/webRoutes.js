const express = require('express');
const router = express.Router();

const { requireAuth } = require('../middlewares/authMiddleware');
const webController = require('../controllers/webController');

function pickHandler(...names) {
  for (const name of names) {
    if (typeof webController[name] === 'function') {
      return webController[name];
    }
  }

  return (req, res) => {
    return res.status(501).send(`
      <h1>Handler belum dibuat</h1>
      <p>Route ini butuh salah satu handler berikut di <b>webController.js</b>:</p>
      <pre>${names.join('\n')}</pre>
    `);
  };
}

function getLaravelUrl() {
  return (process.env.LARAVEL_APP_URL || 'http://127.0.0.1:8000').replace(/\/$/, '');
}

function redirectToLaravelAdmin(req, res) {
  return res.redirect(`${getLaravelUrl()}/admin/dashboard`);
}

// ===============================
// LITERAPLUS USER ROUTES
// ===============================

router.get(
  '/dashboard',
  requireAuth,
  pickHandler('dashboardPage', 'dashboard', 'showDashboard')
);

router.get(
  '/donations',
  requireAuth,
  pickHandler('donationsPage', 'donationPage', 'showDonations')
);

router.post(
  '/donations',
  requireAuth,
  pickHandler('storeDonation', 'createDonation', 'submitDonation')
);

router.get(
  '/rewards',
  requireAuth,
  pickHandler('rewardsPage', 'rewardPage', 'showRewards')
);

router.post(
  '/rewards/redeem',
  requireAuth,
  pickHandler('redeemReward', 'redeemUserReward', 'redeemRewardBook')
);

// ===============================
// ADMIN LITERAPLUS DIMATIKAN
// Semua admin LiteraPlus dilempar ke Laravel admin panel
// ===============================

router.get('/admin', redirectToLaravelAdmin);
router.get('/admin/dashboard', redirectToLaravelAdmin);
router.get('/admin/donations', redirectToLaravelAdmin);
router.get('/admin/reward-books', redirectToLaravelAdmin);

router.post('/admin/donations/:id/approve', redirectToLaravelAdmin);
router.post('/admin/donations/:id/reject', redirectToLaravelAdmin);

// ===============================
// ALIAS
// ===============================

router.get('/poin-saya', requireAuth, (req, res) => {
  return res.redirect('/dashboard');
});

router.get('/reward-exchange', requireAuth, (req, res) => {
  return res.redirect('/rewards');
});

router.get('/donasi-buku', requireAuth, (req, res) => {
  return res.redirect('/donations');
});

module.exports = router;