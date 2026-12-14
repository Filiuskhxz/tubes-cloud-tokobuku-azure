const express = require('express');
const router = express.Router();

const rewardBookApiController = require('../controllers/rewardBookApiController');

const {
  getRewardBooks,
  getRewardBookDetail,
  storeRewardBook,
  updateRewardBook,
  deleteRewardBook,
} = rewardBookApiController;

function ensureHandler(handler, handlerName) {
  if (typeof handler !== 'function') {
    return (req, res) => {
      return res.status(500).json({
        success: false,
        message: `Handler ${handlerName} belum ada atau belum diexport di rewardBookApiController.js`,
      });
    };
  }

  return handler;
}

// PUBLIC
router.get('/reward-books', ensureHandler(getRewardBooks, 'getRewardBooks'));
router.get('/reward-books/:id', ensureHandler(getRewardBookDetail, 'getRewardBookDetail'));

router.get('/rewards', ensureHandler(getRewardBooks, 'getRewardBooks'));
router.get('/rewards/:id', ensureHandler(getRewardBookDetail, 'getRewardBookDetail'));

// ADMIN - sementara tanpa API key dulu biar development jalan
router.get('/admin/reward-books', ensureHandler(getRewardBooks, 'getRewardBooks'));
router.get('/admin/reward-books/:id', ensureHandler(getRewardBookDetail, 'getRewardBookDetail'));

router.post('/admin/reward-books', ensureHandler(storeRewardBook, 'storeRewardBook'));

router.put('/admin/reward-books/:id', ensureHandler(updateRewardBook, 'updateRewardBook'));
router.patch('/admin/reward-books/:id', ensureHandler(updateRewardBook, 'updateRewardBook'));

router.delete('/admin/reward-books/:id', ensureHandler(deleteRewardBook, 'deleteRewardBook'));

module.exports = router;