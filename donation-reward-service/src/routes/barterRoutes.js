const express = require('express');
const multer = require('multer');
const path = require('path');

const router = express.Router();

const { requireAuth } = require('../middlewares/authMiddleware');
const barterController = require('../controllers/barterController');

const storage = multer.diskStorage({
  destination(req, file, cb) {
    cb(null, path.join(__dirname, '../public/uploads/barter-books'));
  },

  filename(req, file, cb) {
    const uniqueName = `${Date.now()}-${Math.round(Math.random() * 1E9)}${path.extname(file.originalname)}`;
    cb(null, uniqueName);
  },
});

const upload = multer({
  storage,
  limits: {
    fileSize: 3 * 1024 * 1024,
  },
  fileFilter(req, file, cb) {
    const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];

    if (!allowedTypes.includes(file.mimetype)) {
      return cb(new Error('Format gambar harus JPG, PNG, atau WEBP.'));
    }

    return cb(null, true);
  },
});

function safeHandler(handlerName) {
  return (req, res, next) => {
    const handler = barterController[handlerName];

    if (typeof handler !== 'function') {
      if (req.originalUrl.startsWith('/api/')) {
        return res.status(500).json({
          success: false,
          message: `Function ${handlerName} belum ada atau belum diexport di controllers/barterController.js.`,
        });
      }

      return res.status(500).send(`
        <h1>Handler tidak ditemukan</h1>
        <p>Function <b>${handlerName}</b> belum ada atau belum diexport di <b>controllers/barterController.js</b>.</p>
      `);
    }

    return handler(req, res, next);
  };
}

function requireInternalApiKey(req, res, next) {
  const apiKey = req.headers['x-literaplus-key'];

  const validApiKey =
    process.env.LITERAPLUS_INTERNAL_API_KEY ||
    process.env.REWARD_SERVICE_API_KEY ||
    'litera-internal-secret';

  if (apiKey !== validApiKey) {
    return res.status(401).json({
      success: false,
      message: 'Unauthorized. API key LiteraPlus tidak valid.',
    });
  }

  return next();
}

// ===============================
// API ADMIN BARTER
// Dipakai Laravel Admin Panel
// ===============================

router.get(
  '/api/admin/barter-transactions',
  requireInternalApiKey,
  safeHandler('adminBarterTransactionsApi')
);

router.post(
  '/api/admin/barter-transactions/:id/book-a-received',
  requireInternalApiKey,
  safeHandler('adminMarkBookAReceivedApi')
);

router.post(
  '/api/admin/barter-transactions/:id/book-b-received',
  requireInternalApiKey,
  safeHandler('adminMarkBookBReceivedApi')
);

router.post(
  '/api/admin/barter-transactions/:id/ship',
  requireInternalApiKey,
  safeHandler('adminShipBarterBooksApi')
);

router.post(
  '/api/admin/barter-transactions/:id/complete',
  requireInternalApiKey,
  safeHandler('adminCompleteBarterTransactionApi')
);

router.post(
  '/api/admin/barter-transactions/:id/cancel',
  requireInternalApiKey,
  safeHandler('adminCancelBarterTransactionApi')
);

// ===============================
// BARTER BOOK USER ROUTES
// ===============================

router.get('/barter-books', requireAuth, safeHandler('barterBooksPage'));

router.get('/barter-books/create', requireAuth, safeHandler('createBarterBookPage'));

router.post(
  '/barter-books',
  requireAuth,
  upload.array('images', 5),
  safeHandler('storeBarterBook')
);

router.get('/barter-books/:id/edit', requireAuth, safeHandler('editBarterBookPage'));

router.post(
  '/barter-books/:id/update',
  requireAuth,
  upload.array('images', 5),
  safeHandler('updateBarterBook')
);

router.get('/barter-books/:id', requireAuth, safeHandler('barterBookDetailPage'));

router.post('/barter-books/:id/offer', requireAuth, safeHandler('submitBarterOffer'));

// ===============================
// MY BARTER
// ===============================

router.get('/my-barter-books', requireAuth, safeHandler('myBarterBooksPage'));

router.get('/barter-offers/incoming', requireAuth, safeHandler('incomingOffersPage'));

router.get('/barter-offers/outgoing', requireAuth, safeHandler('outgoingOffersPage'));

router.post('/barter-offers/:id/accept', requireAuth, safeHandler('acceptBarterOffer'));

router.post('/barter-offers/:id/reject', requireAuth, safeHandler('rejectBarterOffer'));

// ===============================
// AKTIVITAS USER
// Donasi + Barter dalam satu halaman
// ===============================

router.get('/activities', requireAuth, safeHandler('myBarterTransactionsPage'));

router.get('/barter-transactions', requireAuth, safeHandler('myBarterTransactionsPage'));

router.post(
  '/barter-transactions/:id/pay-service-fee',
  requireAuth,
  safeHandler('payBarterServiceFee')
);

router.post(
  '/barter-transactions/:id/confirm-received',
  requireAuth,
  safeHandler('confirmReceivedBook')
);

router.post(
  '/barter-transactions/:id/confirm-received',
  requireAuth,
  safeHandler('confirmReceivedBook')
);

// ===============================
// ADMIN BARTER TRANSACTIONS VIEW NODE
// Opsional, kalau masih mau akses langsung dari Node
// ===============================

router.get(
  '/admin/barter-transactions',
  requireAuth,
  safeHandler('adminBarterTransactionsPage')
);

router.post(
  '/admin/barter-transactions/:id/book-a-received',
  requireAuth,
  safeHandler('adminMarkBookAReceived')
);

router.post(
  '/admin/barter-transactions/:id/book-b-received',
  requireAuth,
  safeHandler('adminMarkBookBReceived')
);

router.post(
  '/admin/barter-transactions/:id/ship',
  requireAuth,
  safeHandler('adminShipBarterBooks')
);

router.post(
  '/admin/barter-transactions/:id/complete',
  requireAuth,
  safeHandler('adminCompleteBarterTransaction')
);

router.post(
  '/admin/barter-transactions/:id/cancel',
  requireAuth,
  safeHandler('adminCancelBarterTransaction')
);

// ===============================
// ALIAS
// ===============================

router.get('/literaswap', requireAuth, (req, res) => {
  return res.redirect('/barter-books');
});

router.get('/barter-buku', requireAuth, (req, res) => {
  return res.redirect('/barter-books');
});

router.get('/aktivitas', requireAuth, (req, res) => {
  return res.redirect('/activities');
});

router.get('/transaksi', requireAuth, (req, res) => {
  return res.redirect('/activities');
});

module.exports = router;