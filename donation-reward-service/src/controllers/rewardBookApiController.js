const {
  RewardBook,
} = require('../models');

const LARAVEL_BASE_URL = process.env.LARAVEL_BASE_URL || 'http://127.0.0.1:8000';

function getExpectedKey() {
  return String(
    process.env.REWARD_SERVICE_API_KEY ||
    process.env.LITERAPLUS_INTERNAL_API_KEY ||
    'tokobuku-secret-key'
  ).trim();
}

function getIncomingKey(req) {
  return String(
    req.headers['x-api-key'] ||
    req.headers['x-reward-service-key'] ||
    req.headers['x-literaplus-key'] ||
    req.headers['authorization']?.replace('Bearer ', '') ||
    req.query.api_key ||
    ''
  ).trim();
}

function checkInternalKey(req, res, next) {
  const expectedKey = getExpectedKey();
  const incomingKey = getIncomingKey(req);

  console.log('=== REWARD SERVICE AUTH CHECK ===');
  console.log('Expected:', expectedKey);
  console.log('Incoming:', incomingKey);

  if (incomingKey !== expectedKey) {
    return res.status(401).json({
      success: false,
      message: 'Unauthorized request to reward service.',
      debug: {
        expected_exists: expectedKey !== '',
        incoming_exists: incomingKey !== '',
      },
    });
  }

  return next();
}

function modelFields() {
  return RewardBook && RewardBook.rawAttributes
    ? Object.keys(RewardBook.rawAttributes)
    : [];
}

function safePayload(payload) {
  const fields = modelFields();
  const result = {};

  Object.keys(payload).forEach((key) => {
    if (fields.includes(key) && payload[key] !== undefined) {
      result[key] = payload[key];
    }
  });

  return result;
}

function buildImageUrl(imagePath) {
  if (!imagePath) return null;

  const image = String(imagePath).trim();

  if (!image) return null;

  if (image.startsWith('http://') || image.startsWith('https://')) {
    return image;
  }

  const cleanImage = image.replace(/^\/+/, '');

  if (cleanImage.startsWith('storage/')) {
    return `${LARAVEL_BASE_URL}/${cleanImage}`;
  }

  return `${LARAVEL_BASE_URL}/storage/${cleanImage}`;
}

function normalizeRewardBook(book) {
  if (!book) return null;

  const item = typeof book.get === 'function'
    ? book.get({ plain: true })
    : book;

  const imageUrl = buildImageUrl(
    item.image_url ||
    item.cover_url ||
    item.image ||
    item.cover ||
    item.thumbnail
  );

  return {
    id: item.id,
    title: item.title || item.name || item.book_title || '-',
    name: item.name || item.title || item.book_title || '-',
    book_title: item.book_title || item.title || item.name || '-',
    author: item.author || '-',
    category: item.category || '-',
    description: item.description || '',

    required_points: Number(item.required_points ?? item.points_required ?? item.points ?? 0),
    points_required: Number(item.points_required ?? item.required_points ?? item.points ?? 0),
    points: Number(item.points ?? item.required_points ?? item.points_required ?? 0),

    stock: Number(item.stock ?? 0),

    image_url: imageUrl,
    cover_url: imageUrl,
    image: imageUrl,

    is_active: item.is_active !== undefined ? Boolean(item.is_active) : true,
    created_at: item.created_at || item.createdAt || null,
    updated_at: item.updated_at || item.updatedAt || null,
  };
}

async function getRewardBooks(req, res) {
  try {
    const books = await RewardBook.findAll({
      order: [['id', 'DESC']],
    });

    return res.json({
      success: true,
      message: 'Data reward book berhasil diambil.',
      data: books.map(normalizeRewardBook),
    });
  } catch (error) {
    return res.status(500).json({
      success: false,
      message: error.message,
      data: [],
    });
  }
}

async function getRewardBookDetail(req, res) {
  try {
    const book = await RewardBook.findByPk(req.params.id);

    if (!book) {
      return res.status(404).json({
        success: false,
        message: 'Reward book tidak ditemukan.',
        data: null,
      });
    }

    return res.json({
      success: true,
      message: 'Detail reward book berhasil diambil.',
      data: normalizeRewardBook(book),
    });
  } catch (error) {
    return res.status(500).json({
      success: false,
      message: error.message,
      data: null,
    });
  }
}

async function storeRewardBook(req, res) {
  try {
    const title = req.body.title || req.body.name || req.body.book_title;

    const requiredPoints = Number(
      req.body.required_points ||
      req.body.points_required ||
      req.body.points ||
      0
    );

    if (!title) {
      return res.status(422).json({
        success: false,
        message: 'Judul reward book wajib diisi.',
      });
    }

    if (requiredPoints <= 0) {
      return res.status(422).json({
        success: false,
        message: 'Poin penukaran wajib lebih dari 0.',
      });
    }

    const imageUrl =
      req.body.image_url ||
      req.body.cover_url ||
      req.body.image ||
      req.body.cover ||
      null;

    const payload = safePayload({
      title,
      name: title,
      book_title: title,
      author: req.body.author || null,
      category: req.body.category || null,
      description: req.body.description || null,

      required_points: requiredPoints,
      points_required: requiredPoints,
      points: requiredPoints,

      stock: Number(req.body.stock || 0),

      image_url: imageUrl,
      cover_url: imageUrl,
      image: imageUrl,

      is_active: req.body.is_active === undefined
        ? true
        : req.body.is_active === true || req.body.is_active === 'true' || req.body.is_active === '1',
    });

    const book = await RewardBook.create(payload);

    return res.status(201).json({
      success: true,
      message: 'Reward book berhasil ditambahkan.',
      data: normalizeRewardBook(book),
    });
  } catch (error) {
    return res.status(500).json({
      success: false,
      message: error.message,
    });
  }
}

async function updateRewardBook(req, res) {
  try {
    const book = await RewardBook.findByPk(req.params.id);

    if (!book) {
      return res.status(404).json({
        success: false,
        message: 'Reward book tidak ditemukan.',
      });
    }

    const title = req.body.title || req.body.name || req.body.book_title;

    const requiredPoints = Number(
      req.body.required_points ||
      req.body.points_required ||
      req.body.points ||
      0
    );

    if (!title) {
      return res.status(422).json({
        success: false,
        message: 'Judul reward book wajib diisi.',
      });
    }

    if (requiredPoints <= 0) {
      return res.status(422).json({
        success: false,
        message: 'Poin penukaran wajib lebih dari 0.',
      });
    }

    const imageUrl =
      req.body.image_url ||
      req.body.cover_url ||
      req.body.image ||
      req.body.cover ||
      book.image_url ||
      null;

    const payload = safePayload({
      title,
      name: title,
      book_title: title,
      author: req.body.author || null,
      category: req.body.category || null,
      description: req.body.description || null,

      required_points: requiredPoints,
      points_required: requiredPoints,
      points: requiredPoints,

      stock: Number(req.body.stock || 0),

      image_url: imageUrl,
      cover_url: imageUrl,
      image: imageUrl,

      is_active: req.body.is_active === undefined
        ? true
        : req.body.is_active === true || req.body.is_active === 'true' || req.body.is_active === '1',
    });

    await book.update(payload);

    return res.json({
      success: true,
      message: 'Reward book berhasil diperbarui.',
      data: normalizeRewardBook(book),
    });
  } catch (error) {
    return res.status(500).json({
      success: false,
      message: error.message,
    });
  }
}

async function deleteRewardBook(req, res) {
  try {
    const book = await RewardBook.findByPk(req.params.id);

    if (!book) {
      return res.status(404).json({
        success: false,
        message: 'Reward book tidak ditemukan.',
      });
    }

    await book.destroy();

    return res.json({
      success: true,
      message: 'Reward book berhasil dihapus.',
    });
  } catch (error) {
    return res.status(500).json({
      success: false,
      message: error.message,
    });
  }
}

module.exports = {
  checkInternalKey,
  getRewardBooks,
  getRewardBookDetail,
  storeRewardBook,
  updateRewardBook,
  deleteRewardBook,
};