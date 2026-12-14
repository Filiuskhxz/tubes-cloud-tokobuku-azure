const express = require('express');
const router = express.Router();

const authController = require('../controllers/authController');

const {
  guestOnly,
} = require('../middlewares/authMiddleware');

function safeHandler(handlerName) {
  return (req, res, next) => {
    const handler = authController[handlerName];

    if (typeof handler !== 'function') {
      return res.status(500).send(`
        <h1>Handler tidak ditemukan</h1>
        <p>Function <b>${handlerName}</b> belum ada atau belum di-export di <b>controllers/authController.js</b>.</p>
      `);
    }

    return handler(req, res, next);
  };
}

// ===============================
// AUTH PAGE
// ===============================

router.get('/login', guestOnly, safeHandler('showLogin'));
router.post('/login', guestOnly, safeHandler('login'));

router.get('/register', guestOnly, safeHandler('showRegister'));
router.post('/register', guestOnly, safeHandler('register'));

// ===============================
// GOOGLE LOGIN NODE LITERAPLUS
// ===============================

router.get('/auth/google', guestOnly, safeHandler('googleRedirect'));
router.get('/auth/google/callback', guestOnly, safeHandler('googleCallback'));

// ===============================
// SSO DARI LARAVEL KE LITERAPLUS
// ===============================

router.get('/auth/sso', safeHandler('ssoLogin'));
router.get('/sso-login', safeHandler('ssoLogin'));

// ===============================
// SESSION CHECK
// ===============================

router.get('/auth/session-status', safeHandler('sessionStatus'));

// ===============================
// LOGOUT
// ===============================

router.post('/logout', safeHandler('logout'));
router.get('/logout', safeHandler('logout'));

module.exports = router;