const express = require('express');
const router = express.Router();

const {
  Donation,
  Member,
  PointHistory,
} = require('../models');

function getModelFields(model) {
  return model && model.rawAttributes ? Object.keys(model.rawAttributes) : [];
}

function onlyModelFields(model, payload) {
  const fields = getModelFields(model);
  const filtered = {};

  Object.keys(payload).forEach((key) => {
    if (fields.includes(key) && payload[key] !== undefined) {
      filtered[key] = payload[key];
    }
  });

  return filtered;
}

function toPlain(model) {
  if (!model) return null;
  return typeof model.get === 'function' ? model.get({ plain: true }) : model;
}

function normalizeDonation(donation) {
  const item = toPlain(donation) || {};
  const member = item.member || item.Member || {};

  return {
    id: item.id ?? null,
    member_id: item.member_id ?? item.memberId ?? item.user_id ?? null,
    user_id: item.user_id ?? item.member_id ?? item.memberId ?? null,

    donor_name:
      item.donor_name ??
      item.name ??
      member.name ??
      '-',

    donor_email:
      item.donor_email ??
      item.email ??
      member.email ??
      '-',

    book_title:
      item.book_title ??
      item.title ??
      item.book_name ??
      '-',

    category: item.category ?? '-',
    condition: item.condition ?? '-',
    description: item.description ?? item.notes ?? '',
    pickup_address: item.pickup_address ?? item.address ?? '',
    phone: item.phone ?? item.phone_number ?? '',

    status: item.status ?? 'pending',
    points_awarded: Number(item.points_awarded ?? item.points ?? 0),
    rejection_reason: item.rejection_reason ?? '',

    created_at: item.created_at ?? item.createdAt ?? null,
    updated_at: item.updated_at ?? item.updatedAt ?? null,
  };
}

router.get('/admin/donations', async (req, res) => {
  console.log('HIT ADAPTER: GET /api/admin/donations');

  try {
    let donations = [];

    if (!Donation) {
      return res.status(500).json({
        success: false,
        message: 'Model Donation tidak ditemukan di src/models/index.js',
        data: [],
      });
    }

    try {
      donations = await Donation.findAll({
        include: [
          {
            model: Member,
            as: 'member',
            required: false,
          },
        ],
        order: [['id', 'DESC']],
      });
    } catch (includeError) {
      donations = await Donation.findAll({
        order: [['id', 'DESC']],
      });
    }

    return res.json({
      success: true,
      message: 'Data donasi berhasil diambil.',
      data: donations.map(normalizeDonation),
    });
  } catch (error) {
    return res.status(500).json({
      success: false,
      message: error.message,
      data: [],
    });
  }
});

router.patch('/admin/donations/:id/approve', async (req, res) => {
  console.log('HIT ADAPTER: PATCH /api/admin/donations/:id/approve');

  try {
    const donation = await Donation.findByPk(req.params.id);

    if (!donation) {
      return res.status(404).json({
        success: false,
        message: 'Donasi tidak ditemukan.',
      });
    }

    if (donation.status === 'approved') {
      return res.status(400).json({
        success: false,
        message: 'Donasi sudah pernah di-approve.',
      });
    }

    const current = toPlain(donation) || {};
    const points = Number(req.body.points_awarded || req.body.points || 20);

    // Update status donasi
    await donation.update(onlyModelFields(Donation, {
      status: 'approved',
      points_awarded: points,
      rejection_reason: null,
    }));

    // Update total_points di member dan catat history
    if (Member && current.user_id) {
      const member = await Member.findOne({
        where: { user_id: current.user_id },
      });

      if (member) {
        await member.update({
          total_points: (Number(member.total_points) || 0) + points,
        });

        if (PointHistory) {
          await PointHistory.create({
            member_id: member.id,
            user_id: member.user_id,
            source: 'donation',
            type: 'earn',
            points: points,
            reference_id: String(current.id),
            description: `Poin dari donasi buku ${current.book_title || '-'}`,
          });
        }
      }
    }

    const updatedDonation = await Donation.findByPk(req.params.id);

    return res.json({
      success: true,
      message: 'Donasi berhasil disetujui.',
      data: normalizeDonation(updatedDonation),
    });
  } catch (error) {
    console.error('Approve error:', error.message);
    return res.status(500).json({
      success: false,
      message: error.message,
    });
  }
});

router.post('/admin/donations/:id/approve', async (req, res) => {
  req.method = 'PATCH';
  return router.handle(req, res);
});

router.patch('/admin/donations/:id/reject', async (req, res) => {
  console.log('HIT ADAPTER: PATCH /api/admin/donations/:id/reject');

  try {
    const donation = await Donation.findByPk(req.params.id);

    if (!donation) {
      return res.status(404).json({
        success: false,
        message: 'Donasi tidak ditemukan.',
      });
    }

    if (donation.status === 'approved') {
      return res.status(400).json({
        success: false,
        message: 'Donasi yang sudah approved tidak bisa ditolak.',
      });
    }

    await donation.update(onlyModelFields(Donation, {
      status: 'rejected',
      rejection_reason: req.body.rejection_reason || req.body.reason || 'Donasi belum memenuhi kriteria.',
      points_awarded: 0,
    }));

    const updatedDonation = await Donation.findByPk(req.params.id);

    return res.json({
      success: true,
      message: 'Donasi berhasil ditolak.',
      data: normalizeDonation(updatedDonation),
    });
  } catch (error) {
    console.error('Reject error:', error.message);
    return res.status(500).json({
      success: false,
      message: error.message,
    });
  }
});

router.post('/admin/donations/:id/reject', async (req, res) => {
  req.method = 'PATCH';
  return router.handle(req, res);
});

module.exports = router;