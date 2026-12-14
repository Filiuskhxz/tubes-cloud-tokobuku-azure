const {
  Donation,
  PointHistory,
  BarterBook,
  BarterBookImage,
  BarterOffer,
  BarterTransaction,
} = require('../models');

function getMember(req) {
  return req.session && req.session.member ? req.session.member : null;
}

function getMemberId(req) {
  const member = getMember(req);
  return member ? Number(member.id || member.user_id) : null;
}

function normalizeCondition(condition) {
  const map = {
    new: 'Baru',
    very_good: 'Sangat Baik',
    good: 'Baik',
    fair: 'Cukup',
    damaged: 'Ada Kerusakan',
  };

  return map[condition] || condition || '-';
}

function normalizeStatus(status) {
  const map = {
    available: 'Tersedia',
    on_negotiation: 'Dalam Negosiasi',
    accepted: 'Barter Disepakati',
    in_shipping_process: 'Proses Pengiriman',
    completed: 'Selesai',
    cancelled: 'Dibatalkan',

    pending: 'Menunggu Respons',
    rejected: 'Ditolak',

    waiting_payment: 'Menunggu Pembayaran Biaya Layanan',
    waiting_users_ship: 'Menunggu Buku Dikirim ke LiteraPlus',
    received_one_book: 'Satu Buku Sudah Diterima',
    received_both_books: 'Kedua Buku Sudah Diterima',
    shipping_to_users: 'Dikirim ke Pengguna',
  };

  return map[status] || status || '-';
}

function normalizeImageUrl(imageUrl) {
  if (!imageUrl) return null;

  let image = String(imageUrl).trim();

  if (!image) return null;

  // Ubah backslash Windows jadi slash URL
  image = image.replace(/\\/g, '/');

  // Kalau sudah full URL
  if (image.startsWith('http://') || image.startsWith('https://')) {
    return image;
  }

  // Kalau tersimpan sebagai path absolut Windows, ambil mulai dari /uploads/
  const uploadIndex = image.indexOf('/uploads/');
  if (uploadIndex !== -1) {
    return image.substring(uploadIndex);
  }

  // Kalau tersimpan dengan public/
  if (image.startsWith('public/')) {
    image = image.replace(/^public\//, '');
  }

  // Kalau tersimpan dengan /public/
  if (image.startsWith('/public/')) {
    image = image.replace(/^\/public\//, '/');
  }

  // Kalau sudah /uploads/
  if (image.startsWith('/uploads/')) {
    return image;
  }

  // Kalau uploads/
  if (image.startsWith('uploads/')) {
    return `/${image}`;
  }

  // Kalau cuma nama file
  return `/uploads/barter-books/${image}`;
}

function getUploadedImages(req) {
  if (!req.files || req.files.length === 0) return [];

  return req.files.map((file) => {
    return `/uploads/barter-books/${file.filename}`;
  });
}

// ===============================
// USER: LIST BUKU BARTER
// ===============================

async function barterBooksPage(req, res) {
  try {
    const books = await BarterBook.findAll({
      where: {
        is_active: true,
      },
      include: [
        {
          model: BarterBookImage,
          as: 'images',
        },
      ],
      order: [['id', 'DESC']],
    });

    return res.render('barter/index', {
      title: 'LiteraSwap',
      member: getMember(req),
      books,
      normalizeCondition,
      normalizeStatus,
      normalizeImageUrl,
      success: req.query.success || null,
      error: req.query.error || null,
    });
  } catch (error) {
    return res.status(500).send(error.message);
  }
}

// ===============================
// USER: FORM TAMBAH BUKU BARTER
// ===============================

function createBarterBookPage(req, res) {
  return res.render('barter/create', {
    title: 'Tambah Buku Barter',
    member: getMember(req),
    error: req.query.error || null,
    success: req.query.success || null,
  });
}

// ===============================
// USER: SIMPAN BUKU BARTER
// ===============================

async function storeBarterBook(req, res) {
  try {
    const member = getMember(req);

    if (!member) {
      return res.redirect('/login');
    }

    const {
      title,
      author,
      category,
      condition,
      condition_description,
      description,
      wanted_category,
      wanted_note,
      city,
      address,
      phone,
    } = req.body;

    if (!title || !category || !condition || !address) {
      return res.redirect('/barter-books/create?error=Judul, kategori, kondisi, dan alamat wajib diisi.');
    }

    const book = await BarterBook.create({
      user_id: member.id || member.user_id,
      user_name: member.name || 'User LiteraPlus',
      user_email: member.email || '-',

      title,
      author: author || null,
      category,
      condition,
      condition_description: condition_description || null,
      description: description || null,

      wanted_category: wanted_category || null,
      wanted_note: wanted_note || null,

      city: city || null,
      address,
      phone: phone || null,

      status: 'available',
      is_active: true,
    });

    const uploadedImages = getUploadedImages(req);

    if (uploadedImages.length > 0) {
      await Promise.all(
        uploadedImages.map((imageUrl) => {
          return BarterBookImage.create({
            barter_book_id: book.id,
            image_url: imageUrl,
          });
        })
      );
    }

    return res.redirect('/barter-books?success=Buku berhasil ditambahkan ke LiteraSwap.');
  } catch (error) {
    return res.redirect(`/barter-books/create?error=${encodeURIComponent(error.message)}`);
  }
}

// ===============================
// USER: DETAIL BUKU BARTER
// ===============================

async function barterBookDetailPage(req, res) {
  try {
    const member = getMember(req);

    if (!member) {
      return res.redirect('/login');
    }

    const book = await BarterBook.findByPk(req.params.id, {
      include: [
        {
          model: BarterBookImage,
          as: 'images',
        },
      ],
    });

    if (!book) {
      return res.status(404).send('Buku barter tidak ditemukan.');
    }

    const memberId = getMemberId(req);

    const myBooks = await BarterBook.findAll({
      where: {
        user_id: memberId,
        status: 'available',
        is_active: true,
      },
      include: [
        {
          model: BarterBookImage,
          as: 'images',
        },
      ],
      order: [['id', 'DESC']],
    });

    const isOwner = Number(book.user_id) === Number(memberId);

    return res.render('barter/detail', {
      title: `${book.title} - LiteraSwap`,
      member,
      book,
      myBooks,
      isOwner,
      normalizeCondition,
      normalizeStatus,
      normalizeImageUrl,
      error: req.query.error || null,
      success: req.query.success || null,
    });
  } catch (error) {
    return res.status(500).send(error.message);
  }
}

// ===============================
// USER: AJUKAN BARTER
// ===============================

async function submitBarterOffer(req, res) {
  try {
    const member = getMember(req);

    if (!member) {
      return res.redirect('/login');
    }

    const memberId = getMemberId(req);

    const requestedBook = await BarterBook.findByPk(req.params.id);

    if (!requestedBook) {
      return res.status(404).send('Buku yang ingin dibarter tidak ditemukan.');
    }

    if (Number(requestedBook.user_id) === Number(memberId)) {
      return res.redirect(`/barter-books/${requestedBook.id}?error=Kamu tidak bisa mengajukan barter ke buku milik sendiri.`);
    }

    const offeredBookId = req.body.offered_book_id;
    const message = req.body.message || null;

    if (!offeredBookId) {
      return res.redirect(`/barter-books/${requestedBook.id}?error=Pilih buku kamu yang ingin ditawarkan.`);
    }

    const offeredBook = await BarterBook.findByPk(offeredBookId);

    if (!offeredBook) {
      return res.redirect(`/barter-books/${requestedBook.id}?error=Buku yang kamu tawarkan tidak ditemukan.`);
    }

    if (Number(offeredBook.user_id) !== Number(memberId)) {
      return res.redirect(`/barter-books/${requestedBook.id}?error=Buku yang ditawarkan bukan milik kamu.`);
    }

    if (requestedBook.status !== 'available') {
      return res.redirect(`/barter-books/${requestedBook.id}?error=Buku ini sedang tidak tersedia untuk barter.`);
    }

    if (offeredBook.status !== 'available') {
      return res.redirect(`/barter-books/${requestedBook.id}?error=Buku yang kamu tawarkan sedang tidak tersedia.`);
    }

    await BarterOffer.create({
      requested_book_id: requestedBook.id,
      offered_book_id: offeredBook.id,
      owner_id: requestedBook.user_id,
      requester_id: memberId,
      requester_name: member.name || 'User LiteraPlus',
      requester_email: member.email || '-',
      message,
      status: 'pending',
    });

    await requestedBook.update({
      status: 'on_negotiation',
    });

    return res.redirect(`/barter-books/${requestedBook.id}?success=Tawaran barter berhasil dikirim. Tunggu respons pemilik buku.`);
  } catch (error) {
    return res.redirect(`/barter-books/${req.params.id}?error=${encodeURIComponent(error.message)}`);
  }
}

// ===============================
// USER: BUKU BARTER SAYA
// ===============================

async function myBarterTransactionsPage(req, res) {
  try {
    const member = getMember(req);

    if (!member) {
      return res.redirect('/login');
    }

    const memberId = getMemberId(req);

    // ===============================
    // AMBIL DATA DONASI USER
    // ===============================
    const rawDonations = await Donation.findAll({
      where: {
        member_id: memberId,
      },
      order: [['id', 'DESC']],
    });

    // ===============================
    // AMBIL RIWAYAT POIN DARI DONASI
    // ===============================
    const pointHistories = await PointHistory.findAll({
      where: {
        member_id: memberId,
      },
      order: [['id', 'DESC']],
    });

    const plainPointHistories = pointHistories.map((history) => {
      return typeof history.get === 'function'
        ? history.get({ plain: true })
        : history;
    });

    const donations = rawDonations.map((donation) => {
      const plainDonation = typeof donation.get === 'function'
        ? donation.get({ plain: true })
        : donation;

      const donationTitle =
        plainDonation.book_title ||
        plainDonation.title ||
        plainDonation.book_name ||
        plainDonation.name ||
        '';

      const relatedPointHistory = plainPointHistories.find((history) => {
        const historyDescription = String(
          history.description ||
          history.note ||
          history.notes ||
          history.remark ||
          ''
        ).toLowerCase();

        const historyType = String(
          history.type ||
          history.source ||
          history.activity_type ||
          ''
        ).toLowerCase();

        const title = String(donationTitle).toLowerCase();

        const isDonationPoint =
          historyType.includes('donation') ||
          historyType.includes('donasi') ||
          historyDescription.includes('donasi');

        const isSameBook =
          title &&
          historyDescription.includes(title);

        return isDonationPoint && (isSameBook || plainPointHistories.length === 1);
      });

      return {
        ...plainDonation,
        points:
          plainDonation.points ||
          plainDonation.point ||
          plainDonation.reward_points ||
          plainDonation.rewardPoints ||
          plainDonation.total_points ||
          plainDonation.totalPoints ||
          relatedPointHistory?.points ||
          relatedPointHistory?.point ||
          relatedPointHistory?.amount ||
          0,
      };
    });

    // ===============================
    // AMBIL DATA TRANSAKSI BARTER USER
    // ===============================
    const allTransactions = await BarterTransaction.findAll({
      include: [
        {
          model: BarterOffer,
          as: 'offer',
        },
        {
          model: BarterBook,
          as: 'bookA',
          include: [{ model: BarterBookImage, as: 'images' }],
        },
        {
          model: BarterBook,
          as: 'bookB',
          include: [{ model: BarterBookImage, as: 'images' }],
        },
      ],
      order: [['id', 'DESC']],
    });

    const transactions = allTransactions.filter((transaction) => {
      return Number(transaction.user_a_id) === memberId || Number(transaction.user_b_id) === memberId;
    });

    return res.render('barter/my-transactions', {
      title: 'Aktivitas Saya',
      member,
      donations,
      transactions,
      normalizeCondition,
      normalizeStatus,
      normalizeImageUrl,
      success: req.query.success || null,
      error: req.query.error || null,
    });
  } catch (error) {
    console.error('MY ACTIVITIES ERROR:', error);
    return res.status(500).send(error.message);
  }
}

// ===============================
// USER: TAWARAN MASUK KE BUKU SAYA
// ===============================

async function incomingOffersPage(req, res) {
  try {
    const member = getMember(req);

    if (!member) {
      return res.redirect('/login');
    }

    const offers = await BarterOffer.findAll({
      where: {
        owner_id: getMemberId(req),
      },
      include: [
        {
          model: BarterBook,
          as: 'requestedBook',
          include: [{ model: BarterBookImage, as: 'images' }],
        },
        {
          model: BarterBook,
          as: 'offeredBook',
          include: [{ model: BarterBookImage, as: 'images' }],
        },
      ],
      order: [['id', 'DESC']],
    });

    return res.render('barter/incoming-offers', {
      title: 'Tawaran Barter Masuk',
      member,
      offers,
      normalizeCondition,
      normalizeStatus,
      normalizeImageUrl,
      success: req.query.success || null,
      error: req.query.error || null,
    });
  } catch (error) {
    return res.status(500).send(error.message);
  }
}

// ===============================
// USER: TAWARAN YANG SAYA KIRIM
// ===============================

async function outgoingOffersPage(req, res) {
  try {
    const member = getMember(req);

    if (!member) {
      return res.redirect('/login');
    }

    const offers = await BarterOffer.findAll({
      where: {
        requester_id: getMemberId(req),
      },
      include: [
        {
          model: BarterBook,
          as: 'requestedBook',
          include: [{ model: BarterBookImage, as: 'images' }],
        },
        {
          model: BarterBook,
          as: 'offeredBook',
          include: [{ model: BarterBookImage, as: 'images' }],
        },
      ],
      order: [['id', 'DESC']],
    });

    return res.render('barter/outgoing-offers', {
      title: 'Tawaran Saya',
      member,
      offers,
      normalizeCondition,
      normalizeStatus,
      normalizeImageUrl,
      success: req.query.success || null,
      error: req.query.error || null,
    });
  } catch (error) {
    return res.status(500).send(error.message);
  }
}

// ===============================
// USER: TERIMA TAWARAN
// ===============================

async function acceptBarterOffer(req, res) {
  try {
    const member = getMember(req);

    if (!member) {
      return res.redirect('/login');
    }

    const memberId = getMemberId(req);

    const offer = await BarterOffer.findByPk(req.params.id, {
      include: [
        {
          model: BarterBook,
          as: 'requestedBook',
        },
        {
          model: BarterBook,
          as: 'offeredBook',
        },
      ],
    });

    if (!offer) {
      return res.redirect('/barter-offers/incoming?error=Tawaran barter tidak ditemukan.');
    }

    if (Number(offer.owner_id) !== Number(memberId)) {
      return res.redirect('/barter-offers/incoming?error=Kamu tidak punya akses ke tawaran ini.');
    }

    if (offer.status !== 'pending') {
      return res.redirect('/barter-offers/incoming?error=Tawaran ini sudah diproses sebelumnya.');
    }

    await offer.update({
      status: 'accepted',
    });

    if (offer.requestedBook) {
      await offer.requestedBook.update({
        status: 'accepted',
      });
    }

    if (offer.offeredBook) {
      await offer.offeredBook.update({
        status: 'accepted',
      });
    }

    await BarterTransaction.create({
      barter_offer_id: offer.id,

      user_a_id: offer.owner_id,
      user_b_id: offer.requester_id,

      book_a_id: offer.requested_book_id,
      book_b_id: offer.offered_book_id,

      // Setelah tawaran diterima, transaksi belum langsung diproses admin.
      // User harus bayar biaya layanan dulu.
      admin_status: 'waiting_payment',

      // Revenue stream LiteraPlus dari biaya layanan barter.
      service_fee: 5000,
      payment_status: 'unpaid',
      payment_method: null,
      paid_at: null,
      payment_reference: null,

      book_a_received_by_admin: false,
      book_b_received_by_admin: false,

      tracking_to_user_a: null,
      tracking_to_user_b: null,

      user_a_confirmed_received: false,
      user_b_confirmed_received: false,

      completed_at: null,
    });

    return res.redirect(
      '/barter-offers/incoming?success=Tawaran diterima. Transaksi barter dibuat dan menunggu pembayaran biaya layanan.'
    );
  } catch (error) {
    console.error('ACCEPT BARTER OFFER ERROR:', error);
    return res.redirect(`/barter-offers/incoming?error=${encodeURIComponent(error.message)}`);
  }
}

// ===============================
// USER: TOLAK TAWARAN
// ===============================

async function rejectBarterOffer(req, res) {
  try {
    const member = getMember(req);

    if (!member) {
      return res.redirect('/login');
    }

    const memberId = getMemberId(req);

    const offer = await BarterOffer.findByPk(req.params.id, {
      include: [
        {
          model: BarterBook,
          as: 'requestedBook',
        },
      ],
    });

    if (!offer) {
      return res.redirect('/barter-offers/incoming?error=Tawaran barter tidak ditemukan.');
    }

    if (Number(offer.owner_id) !== Number(memberId)) {
      return res.redirect('/barter-offers/incoming?error=Kamu tidak punya akses ke tawaran ini.');
    }

    await offer.update({
      status: 'rejected',
    });

    if (offer.requestedBook) {
      await offer.requestedBook.update({
        status: 'available',
      });
    }

    return res.redirect('/barter-offers/incoming?success=Tawaran berhasil ditolak.');
  } catch (error) {
    return res.redirect(`/barter-offers/incoming?error=${encodeURIComponent(error.message)}`);
  }
}

// ===============================
// USER: TRANSAKSI BARTER SAYA
// ===============================

async function myBarterTransactionsPage(req, res) {
  try {
    const member = getMember(req);

    if (!member) {
      return res.redirect('/login');
    }

    const memberId = getMemberId(req);

    // ===============================
    // AMBIL DATA DONASI USER
    // ===============================
    const rawDonations = await Donation.findAll({
      where: {
        member_id: memberId,
      },
      order: [['id', 'DESC']],
    });

    const plainDonations = rawDonations.map((donation) => {
      return typeof donation.get === 'function'
        ? donation.get({ plain: true })
        : donation;
    });

    // ===============================
    // AMBIL POINT HISTORY DONASI USER
    // Source mengikuti sistem dashboard
    // ===============================
    const donationPointHistories = await PointHistory.findAll({
      where: {
        member_id: memberId,
        source: 'donation',
        type: 'earn',
      },
      order: [['id', 'DESC']],
    });

    const plainDonationPointHistories = donationPointHistories.map((history) => {
      return typeof history.get === 'function'
        ? history.get({ plain: true })
        : history;
    });

    // Tempelkan poin dari point_histories ke masing-masing donasi
    const donations = plainDonations.map((donation) => {
      const relatedHistories = plainDonationPointHistories.filter((history) => {
        return String(history.reference_id) === String(donation.id);
      });

      const donationPoints = relatedHistories.reduce((total, history) => {
        return total + Number(history.points || 0);
      }, 0);

      return {
        ...donation,
        points: donationPoints,
      };
    });

    // ===============================
    // AMBIL DATA TRANSAKSI BARTER USER
    // ===============================
    const allTransactions = await BarterTransaction.findAll({
      include: [
        {
          model: BarterOffer,
          as: 'offer',
        },
        {
          model: BarterBook,
          as: 'bookA',
          include: [{ model: BarterBookImage, as: 'images' }],
        },
        {
          model: BarterBook,
          as: 'bookB',
          include: [{ model: BarterBookImage, as: 'images' }],
        },
      ],
      order: [['id', 'DESC']],
    });

    const transactions = allTransactions.filter((transaction) => {
      return Number(transaction.user_a_id) === memberId || Number(transaction.user_b_id) === memberId;
    });

    return res.render('barter/my-transactions', {
      title: 'Aktivitas Saya',
      member,
      donations,
      transactions,
      normalizeCondition,
      normalizeStatus,
      normalizeImageUrl,
      success: req.query.success || null,
      error: req.query.error || null,
    });
  } catch (error) {
    console.error('MY ACTIVITIES ERROR:', error);
    return res.status(500).send(error.message);
  }
}

// ===============================
// USER: KONFIRMASI BUKU DITERIMA
// ===============================

async function confirmReceivedBook(req, res) {
  try {
    const member = getMember(req);

    if (!member) {
      return res.redirect('/login');
    }

    const memberId = getMemberId(req);

    const transaction = await BarterTransaction.findByPk(req.params.id);

    if (!transaction) {
      return res.redirect('/barter-transactions?error=Transaksi barter tidak ditemukan.');
    }

    if (Number(transaction.user_a_id) === memberId) {
      await transaction.update({
        user_a_confirmed_received: true,
      });
    } else if (Number(transaction.user_b_id) === memberId) {
      await transaction.update({
        user_b_confirmed_received: true,
      });
    } else {
      return res.redirect('/barter-transactions?error=Kamu tidak punya akses ke transaksi ini.');
    }

    const updatedTransaction = await BarterTransaction.findByPk(req.params.id);

    if (
      updatedTransaction.user_a_confirmed_received &&
      updatedTransaction.user_b_confirmed_received
    ) {
      await updatedTransaction.update({
        admin_status: 'completed',
        completed_at: new Date(),
      });

      await BarterBook.update(
        { status: 'completed' },
        {
          where: {
            id: [
              updatedTransaction.book_a_id,
              updatedTransaction.book_b_id,
            ],
          },
        }
      );
    }

    return res.redirect('/barter-transactions?success=Konfirmasi penerimaan buku berhasil disimpan.');
  } catch (error) {
    return res.redirect(`/barter-transactions?error=${encodeURIComponent(error.message)}`);
  }
}

async function editBarterBookPage(req, res) {
  try {
    const member = getMember(req);

    if (!member) {
      return res.redirect('/login');
    }

    const memberId = getMemberId(req);

    const book = await BarterBook.findByPk(req.params.id, {
      include: [
        {
          model: BarterBookImage,
          as: 'images',
        },
      ],
    });

    if (!book) {
      return res.status(404).send('Buku barter tidak ditemukan.');
    }

    if (Number(book.user_id) !== Number(memberId)) {
      return res.redirect('/my-barter-books?error=Kamu hanya bisa mengedit buku milik sendiri.');
    }

    if (!['available', 'on_negotiation'].includes(book.status)) {
      return res.redirect('/my-barter-books?error=Buku yang sudah masuk proses barter tidak bisa diedit.');
    }

    return res.render('barter/edit', {
      title: 'Edit Buku Barter',
      member,
      book,
      normalizeCondition,
      normalizeStatus,
      normalizeImageUrl,
      error: req.query.error || null,
      success: req.query.success || null,
    });
  } catch (error) {
    return res.status(500).send(error.message);
  }
}

async function updateBarterBook(req, res) {
  try {
    const member = getMember(req);

    if (!member) {
      return res.redirect('/login');
    }

    const memberId = getMemberId(req);

    const book = await BarterBook.findByPk(req.params.id, {
      include: [
        {
          model: BarterBookImage,
          as: 'images',
        },
      ],
    });

    if (!book) {
      return res.status(404).send('Buku barter tidak ditemukan.');
    }

    if (Number(book.user_id) !== Number(memberId)) {
      return res.redirect('/my-barter-books?error=Kamu hanya bisa mengedit buku milik sendiri.');
    }

    if (!['available', 'on_negotiation'].includes(book.status)) {
      return res.redirect('/my-barter-books?error=Buku yang sudah masuk proses barter tidak bisa diedit.');
    }

    const {
      title,
      author,
      category,
      condition,
      condition_description,
      description,
      wanted_category,
      wanted_note,
      city,
      address,
      phone,
    } = req.body;

    if (!title || !category || !condition || !address) {
      return res.redirect(`/barter-books/${book.id}/edit?error=Judul, kategori, kondisi, dan alamat wajib diisi.`);
    }

    await book.update({
      title,
      author: author || null,
      category,
      condition,
      condition_description: condition_description || null,
      description: description || null,
      wanted_category: wanted_category || null,
      wanted_note: wanted_note || null,
      city: city || null,
      address,
      phone: phone || null,
    });

    const uploadedImages = getUploadedImages(req);

    // Kalau user upload foto baru, foto lama diganti.
    // Kalau tidak upload foto baru, foto lama tetap.
    if (uploadedImages.length > 0) {
      await BarterBookImage.destroy({
        where: {
          barter_book_id: book.id,
        },
      });

      await Promise.all(
        uploadedImages.map((imageUrl) => {
          return BarterBookImage.create({
            barter_book_id: book.id,
            image_url: imageUrl,
          });
        })
      );
    }

    return res.redirect(`/barter-books/${book.id}?success=Informasi buku berhasil diperbarui.`);
  } catch (error) {
    return res.redirect(`/barter-books/${req.params.id}/edit?error=${encodeURIComponent(error.message)}`);
  }
}

// ===============================
// USER: BUKU BARTER SAYA
// ===============================

async function myBarterBooksPage(req, res) {
  try {
    const member = getMember(req);

    if (!member) {
      return res.redirect('/login');
    }

    const books = await BarterBook.findAll({
      where: {
        user_id: getMemberId(req),
      },
      include: [
        {
          model: BarterBookImage,
          as: 'images',
        },
      ],
      order: [['id', 'DESC']],
    });

    return res.render('barter/my-books', {
      title: 'Buku Barter Saya',
      member,
      books,
      normalizeCondition,
      normalizeStatus,
      normalizeImageUrl,
      success: req.query.success || null,
      error: req.query.error || null,
    });
  } catch (error) {
    console.error('MY BARTER BOOKS ERROR:', error);
    return res.status(500).send(error.message);
  }
}

function ensureAdmin(req, res) {
  const member = getMember(req);

  if (!member) {
    res.redirect('/login');
    return null;
  }

  if (member.role !== 'admin') {
    res.status(403).send('Akses ditolak. Halaman ini hanya untuk admin.');
    return null;
  }

  return member;
}

function getNextAdminStatus(transaction) {
  const bookAReceived = Boolean(transaction.book_a_received_by_admin);
  const bookBReceived = Boolean(transaction.book_b_received_by_admin);

  if (bookAReceived && bookBReceived) {
    return 'received_both_books';
  }

  if (bookAReceived || bookBReceived) {
    return 'received_one_book';
  }

  return 'waiting_users_ship';
}

async function adminBarterTransactionsPage(req, res) {
  try {
    const member = ensureAdmin(req, res);
    if (!member) return;

    const transactions = await BarterTransaction.findAll({
      include: [
        {
          model: BarterOffer,
          as: 'offer',
        },
        {
          model: BarterBook,
          as: 'bookA',
          include: [{ model: BarterBookImage, as: 'images' }],
        },
        {
          model: BarterBook,
          as: 'bookB',
          include: [{ model: BarterBookImage, as: 'images' }],
        },
      ],
      order: [['id', 'DESC']],
    });

    return res.render('barter/admin-transactions', {
      title: 'Admin Transaksi Barter',
      member,
      transactions,
      normalizeCondition,
      normalizeStatus,
      normalizeImageUrl,
      success: req.query.success || null,
      error: req.query.error || null,
    });
  } catch (error) {
    console.error('ADMIN BARTER TRANSACTIONS ERROR:', error);
    return res.status(500).send(error.message);
  }
}

async function adminMarkBookAReceived(req, res) {
  try {
    const member = ensureAdmin(req, res);
    if (!member) return;

    const transaction = await BarterTransaction.findByPk(req.params.id);

    if (!transaction) {
      return res.redirect('/admin/barter-transactions?error=Transaksi barter tidak ditemukan.');
    }

    await transaction.update({
      book_a_received_by_admin: true,
      admin_status: getNextAdminStatus({
        ...transaction.get({ plain: true }),
        book_a_received_by_admin: true,
      }),
    });

    return res.redirect('/admin/barter-transactions?success=Buku A berhasil ditandai sudah diterima LiteraPlus.');
  } catch (error) {
    return res.redirect(`/admin/barter-transactions?error=${encodeURIComponent(error.message)}`);
  }
}

async function adminMarkBookBReceived(req, res) {
  try {
    const member = ensureAdmin(req, res);
    if (!member) return;

    const transaction = await BarterTransaction.findByPk(req.params.id);

    if (!transaction) {
      return res.redirect('/admin/barter-transactions?error=Transaksi barter tidak ditemukan.');
    }

    await transaction.update({
      book_b_received_by_admin: true,
      admin_status: getNextAdminStatus({
        ...transaction.get({ plain: true }),
        book_b_received_by_admin: true,
      }),
    });

    return res.redirect('/admin/barter-transactions?success=Buku B berhasil ditandai sudah diterima LiteraPlus.');
  } catch (error) {
    return res.redirect(`/admin/barter-transactions?error=${encodeURIComponent(error.message)}`);
  }
}

async function adminShipBarterBooks(req, res) {
  try {
    const member = ensureAdmin(req, res);
    if (!member) return;

    const transaction = await BarterTransaction.findByPk(req.params.id);

    if (!transaction) {
      return res.redirect('/admin/barter-transactions?error=Transaksi barter tidak ditemukan.');
    }

    const { tracking_to_user_a, tracking_to_user_b } = req.body;

    if (!transaction.book_a_received_by_admin || !transaction.book_b_received_by_admin) {
      return res.redirect('/admin/barter-transactions?error=Kedua buku harus diterima admin dulu sebelum dikirim ke user.');
    }

    await transaction.update({
      tracking_to_user_a: tracking_to_user_a || null,
      tracking_to_user_b: tracking_to_user_b || null,
      admin_status: 'shipping_to_users',
    });

    return res.redirect('/admin/barter-transactions?success=Resi berhasil disimpan. Status transaksi berubah menjadi sedang dikirim ke user.');
  } catch (error) {
    return res.redirect(`/admin/barter-transactions?error=${encodeURIComponent(error.message)}`);
  }
}

async function adminCompleteBarterTransaction(req, res) {
  try {
    const member = ensureAdmin(req, res);
    if (!member) return;

    const transaction = await BarterTransaction.findByPk(req.params.id);

    if (!transaction) {
      return res.redirect('/admin/barter-transactions?error=Transaksi barter tidak ditemukan.');
    }

    await transaction.update({
      admin_status: 'completed',
      user_a_confirmed_received: true,
      user_b_confirmed_received: true,
    });

    await BarterBook.update(
      { status: 'completed' },
      {
        where: {
          id: [transaction.book_a_id, transaction.book_b_id],
        },
      }
    );

    return res.redirect('/admin/barter-transactions?success=Transaksi barter berhasil diselesaikan.');
  } catch (error) {
    return res.redirect(`/admin/barter-transactions?error=${encodeURIComponent(error.message)}`);
  }
}

async function adminCancelBarterTransaction(req, res) {
  try {
    const member = ensureAdmin(req, res);
    if (!member) return;

    const transaction = await BarterTransaction.findByPk(req.params.id);

    if (!transaction) {
      return res.redirect('/admin/barter-transactions?error=Transaksi barter tidak ditemukan.');
    }

    await transaction.update({
      admin_status: 'cancelled',
    });

    await BarterBook.update(
      { status: 'available' },
      {
        where: {
          id: [transaction.book_a_id, transaction.book_b_id],
        },
      }
    );

    return res.redirect('/admin/barter-transactions?success=Transaksi barter dibatalkan dan buku dikembalikan ke status tersedia.');
  } catch (error) {
    return res.redirect(`/admin/barter-transactions?error=${encodeURIComponent(error.message)}`);
  }
}

// ===============================
// ADMIN BARTER API
// Dipakai Laravel Admin Panel
// ===============================

function getNextAdminStatus(transactionData) {
  const bookAReceived = Boolean(transactionData.book_a_received_by_admin);
  const bookBReceived = Boolean(transactionData.book_b_received_by_admin);

  if (bookAReceived && bookBReceived) {
    return 'received_both_books';
  }

  if (bookAReceived || bookBReceived) {
    return 'received_one_book';
  }

  return 'waiting_users_ship';
}

function getBaseUrl(req) {
  return `${req.protocol}://${req.get('host')}`;
}

function toAbsoluteImageUrl(req, imageUrl) {
  const normalized = normalizeImageUrl(imageUrl);

  if (!normalized) return null;

  if (normalized.startsWith('http://') || normalized.startsWith('https://')) {
    return normalized;
  }

  return `${getBaseUrl(req)}${normalized}`;
}

function serializeBookForLaravel(req, book) {
  if (!book) return null;

  const plainBook = book.get ? book.get({ plain: true }) : book;
  const images = plainBook.images || [];
  const firstImage = images.length > 0 ? images[0].image_url : null;

  return {
    id: plainBook.id,
    user_id: plainBook.user_id,
    user_name: plainBook.user_name,
    user_email: plainBook.user_email,

    title: plainBook.title,
    author: plainBook.author,
    category: plainBook.category,
    condition: plainBook.condition,
    condition_label: normalizeCondition(plainBook.condition),
    description: plainBook.description,
    wanted_category: plainBook.wanted_category,
    wanted_note: plainBook.wanted_note,

    city: plainBook.city,
    address: plainBook.address,
    phone: plainBook.phone,

    status: plainBook.status,
    status_label: normalizeStatus(plainBook.status),

    image_url: toAbsoluteImageUrl(req, firstImage),
    images: images.map((image) => ({
      id: image.id,
      image_url: toAbsoluteImageUrl(req, image.image_url),
    })),
  };
}

function serializeTransactionForLaravel(req, transaction) {
  const item = transaction.get ? transaction.get({ plain: true }) : transaction;

  return {
    id: item.id,

    barter_offer_id: item.barter_offer_id,
    user_a_id: item.user_a_id,
    user_b_id: item.user_b_id,
    book_a_id: item.book_a_id,
    book_b_id: item.book_b_id,

    admin_status: item.admin_status || 'waiting_payment',
    admin_status_label: normalizeStatus(item.admin_status || 'waiting_payment'),

    service_fee: item.service_fee || 5000,
    payment_status: item.payment_status || 'unpaid',
    payment_method: item.payment_method || null,
    paid_at: item.paid_at || null,
    payment_reference: item.payment_reference || null,

    book_a_received_by_admin: Boolean(item.book_a_received_by_admin),
    book_b_received_by_admin: Boolean(item.book_b_received_by_admin),

    tracking_to_user_a: item.tracking_to_user_a || null,
    tracking_to_user_b: item.tracking_to_user_b || null,

    user_a_confirmed_received: Boolean(item.user_a_confirmed_received),
    user_b_confirmed_received: Boolean(item.user_b_confirmed_received),

    created_at: item.createdAt || item.created_at || null,
    updated_at: item.updatedAt || item.updated_at || null,

    offer: item.offer || null,
    book_a: serializeBookForLaravel(req, item.bookA),
    book_b: serializeBookForLaravel(req, item.bookB),
  };
}

async function adminBarterTransactionsApi(req, res) {
  try {
    const transactions = await BarterTransaction.findAll({
      include: [
        {
          model: BarterOffer,
          as: 'offer',
        },
        {
          model: BarterBook,
          as: 'bookA',
          include: [
            {
              model: BarterBookImage,
              as: 'images',
            },
          ],
        },
        {
          model: BarterBook,
          as: 'bookB',
          include: [
            {
              model: BarterBookImage,
              as: 'images',
            },
          ],
        },
      ],
      order: [['id', 'DESC']],
    });

    const plainTransactions = transactions.map((transaction) =>
      serializeTransactionForLaravel(req, transaction)
    );

    const stats = {
      total: plainTransactions.length,

      waiting_payment: plainTransactions.filter(
        (item) => item.admin_status === 'waiting_payment' || item.payment_status === 'unpaid'
      ).length,

      paid: plainTransactions.filter(
        (item) => item.payment_status === 'paid'
      ).length,

      waiting: plainTransactions.filter(
        (item) => item.admin_status === 'waiting_users_ship'
      ).length,

      received: plainTransactions.filter((item) =>
        ['received_one_book', 'received_both_books'].includes(item.admin_status)
      ).length,

      shipping: plainTransactions.filter(
        (item) => item.admin_status === 'shipping_to_users'
      ).length,

      completed: plainTransactions.filter(
        (item) => item.admin_status === 'completed'
      ).length,

      revenue: plainTransactions
        .filter((item) => item.payment_status === 'paid')
        .reduce((total, item) => total + Number(item.service_fee || 0), 0),
    };

    return res.json({
      success: true,
      message: 'Data transaksi barter berhasil diambil.',
      data: {
        stats,
        transactions: plainTransactions,
      },
    });
  } catch (error) {
    console.error('ADMIN BARTER API ERROR:', error);

    return res.status(500).json({
      success: false,
      message: error.message,
    });
  }
}

async function adminMarkBookAReceivedApi(req, res) {
  try {
    const transaction = await BarterTransaction.findByPk(req.params.id);

    if (!transaction) {
      return res.status(404).json({
        success: false,
        message: 'Transaksi barter tidak ditemukan.',
      });
    }

    if (transaction.payment_status !== 'paid') {
      return res.status(422).json({
        success: false,
        message: 'Biaya layanan barter belum dibayar. Admin belum bisa memproses transaksi ini.',
      });
    }

    const plainTransaction = transaction.get({ plain: true });

    await transaction.update({
      book_a_received_by_admin: true,
      admin_status: getNextAdminStatus({
        ...plainTransaction,
        book_a_received_by_admin: true,
      }),
    });

    return res.json({
      success: true,
      message: 'Buku A berhasil ditandai diterima LiteraPlus.',
    });
  } catch (error) {
    console.error('ADMIN MARK BOOK A ERROR:', error);

    return res.status(500).json({
      success: false,
      message: error.message,
    });
  }
}

async function adminMarkBookBReceivedApi(req, res) {
  try {
    const transaction = await BarterTransaction.findByPk(req.params.id);

    if (!transaction) {
      return res.status(404).json({
        success: false,
        message: 'Transaksi barter tidak ditemukan.',
      });
    }

    if (transaction.payment_status !== 'paid') {
      return res.status(422).json({
        success: false,
        message: 'Biaya layanan barter belum dibayar. Admin belum bisa memproses transaksi ini.',
      });
    }

    const plainTransaction = transaction.get({ plain: true });

    await transaction.update({
      book_b_received_by_admin: true,
      admin_status: getNextAdminStatus({
        ...plainTransaction,
        book_b_received_by_admin: true,
      }),
    });

    return res.json({
      success: true,
      message: 'Buku B berhasil ditandai diterima LiteraPlus.',
    });
  } catch (error) {
    console.error('ADMIN MARK BOOK B ERROR:', error);

    return res.status(500).json({
      success: false,
      message: error.message,
    });
  }
}

async function adminShipBarterBooksApi(req, res) {
  try {
    const transaction = await BarterTransaction.findByPk(req.params.id);

    if (!transaction) {
      return res.status(404).json({
        success: false,
        message: 'Transaksi barter tidak ditemukan.',
      });
    }

    if (transaction.payment_status !== 'paid') {
      return res.status(422).json({
        success: false,
        message: 'Biaya layanan barter belum dibayar. Admin belum bisa mengirim buku ke user.',
      });
    }

    if (!transaction.book_a_received_by_admin || !transaction.book_b_received_by_admin) {
      return res.status(422).json({
        success: false,
        message: 'Kedua buku harus diterima LiteraPlus dulu sebelum dikirim ke user.',
      });
    }

    const {
      tracking_to_user_a,
      tracking_to_user_b,
    } = req.body;

    await transaction.update({
      tracking_to_user_a: tracking_to_user_a || null,
      tracking_to_user_b: tracking_to_user_b || null,
      admin_status: 'shipping_to_users',
    });

    return res.json({
      success: true,
      message: 'Resi berhasil disimpan. Status berubah menjadi sedang dikirim ke user.',
    });
  } catch (error) {
    console.error('ADMIN SHIP BARTER ERROR:', error);

    return res.status(500).json({
      success: false,
      message: error.message,
    });
  }
}

async function adminCompleteBarterTransactionApi(req, res) {
  try {
    const transaction = await BarterTransaction.findByPk(req.params.id);

    if (!transaction) {
      return res.status(404).json({
        success: false,
        message: 'Transaksi barter tidak ditemukan.',
      });
    }

    await transaction.update({
      admin_status: 'completed',
      user_a_confirmed_received: true,
      user_b_confirmed_received: true,
      completed_at: new Date(),
    });

    await BarterBook.update(
      {
        status: 'completed',
      },
      {
        where: {
          id: [
            transaction.book_a_id,
            transaction.book_b_id,
          ],
        },
      }
    );

    return res.json({
      success: true,
      message: 'Transaksi barter berhasil diselesaikan.',
    });
  } catch (error) {
    console.error('ADMIN COMPLETE BARTER ERROR:', error);

    return res.status(500).json({
      success: false,
      message: error.message,
    });
  }
}

async function adminCancelBarterTransactionApi(req, res) {
  try {
    const transaction = await BarterTransaction.findByPk(req.params.id);

    if (!transaction) {
      return res.status(404).json({
        success: false,
        message: 'Transaksi barter tidak ditemukan.',
      });
    }

    await transaction.update({
      admin_status: 'cancelled',
    });

    await BarterBook.update(
      {
        status: 'available',
      },
      {
        where: {
          id: [
            transaction.book_a_id,
            transaction.book_b_id,
          ],
        },
      }
    );

    return res.json({
      success: true,
      message: 'Transaksi barter berhasil dibatalkan.',
    });
  } catch (error) {
    console.error('ADMIN CANCEL BARTER ERROR:', error);

    return res.status(500).json({
      success: false,
      message: error.message,
    });
  }
}

async function payBarterServiceFee(req, res) {
  try {
    const member = getMember(req);

    if (!member) {
      return res.redirect('/login');
    }

    const memberId = getMemberId(req);

    const transaction = await BarterTransaction.findByPk(req.params.id);

    if (!transaction) {
      return res.redirect('/activities?error=Transaksi barter tidak ditemukan.');
    }

    const isParticipant =
      Number(transaction.user_a_id) === Number(memberId) ||
      Number(transaction.user_b_id) === Number(memberId);

    if (!isParticipant) {
      return res.redirect('/activities?error=Kamu tidak punya akses ke transaksi ini.');
    }

    if (transaction.payment_status === 'paid') {
      return res.redirect('/activities?success=Biaya layanan barter sudah dibayar.');
    }

    await transaction.update({
      payment_status: 'paid',
      payment_method: 'simulation',
      paid_at: new Date(),
      payment_reference: `SIM-BARTER-${transaction.id}-${Date.now()}`,
      admin_status: 'waiting_users_ship',
    });

    return res.redirect('/activities?success=Biaya layanan barter berhasil dibayar. Proses barter bisa dilanjutkan.');
  } catch (error) {
    console.error('PAY BARTER SERVICE FEE ERROR:', error);
    return res.redirect(`/activities?error=${encodeURIComponent(error.message)}`);
  }
}

module.exports = {
  barterBooksPage,
  createBarterBookPage,
  storeBarterBook,
  barterBookDetailPage,
  submitBarterOffer,

  myBarterBooksPage,
  incomingOffersPage,
  outgoingOffersPage,

  acceptBarterOffer,
  rejectBarterOffer,

  myBarterTransactionsPage,
  confirmReceivedBook,
  editBarterBookPage,
  updateBarterBook,
  myBarterTransactionsPage,
  payBarterServiceFee,
  confirmReceivedBook,
  editBarterBookPage,
  updateBarterBook,

  adminBarterTransactionsApi,
  adminMarkBookAReceivedApi,
  adminMarkBookBReceivedApi,
  adminShipBarterBooksApi,
  adminCompleteBarterTransactionApi,
  adminCancelBarterTransactionApi,
};  