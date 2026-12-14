const axios = require('axios');

const {
  Member,
  MemberLevel,
} = require('../models');

function getAttributes(model) {
  return model && model.rawAttributes ? Object.keys(model.rawAttributes) : [];
}

function onlyModelFields(model, payload) {
  const attributes = getAttributes(model);
  const filtered = {};

  Object.keys(payload).forEach((key) => {
    if (attributes.includes(key) && payload[key] !== undefined) {
      filtered[key] = payload[key];
    }
  });

  return filtered;
}

async function getDefaultLevelId() {
  const level = await MemberLevel.findOne({
    order: [['min_points', 'ASC']],
  });

  return level ? level.id : null;
}

function toSessionMember(member, role = 'user') {
  return {
    id: member.id,
    user_id: member.user_id,
    name: member.name,
    email: member.email,
    role: role || 'user',
    auth_provider: member.auth_provider || 'laravel_sync',
  };
}

function getInternalHeaders() {
  return {
    'X-LITERAPLUS-KEY':
      process.env.LITERAPLUS_INTERNAL_API_KEY || 'litera-internal-secret',
    Accept: 'application/json',
  };
}

function getErrorMessage(error, fallback) {
  return error.response?.data?.message || error.message || fallback;
}

async function verifyWithLaravel({ email, password }) {
  try {
    const verifyUrl =
      process.env.LARAVEL_AUTH_VERIFY_URL ||
      'http://127.0.0.1:8000/literaplus/auth/verify';

    const response = await axios.post(
      verifyUrl,
      { email, password },
      { headers: getInternalHeaders() }
    );

    if (!response.data || response.data.success !== true) {
      throw new Error(response.data?.message || 'Email atau password salah.');
    }

    return response.data.data;
  } catch (error) {
    throw new Error(getErrorMessage(error, 'Email atau password salah.'));
  }
}

async function registerToLaravel({ name, email, password }) {
  try {
    const registerUrl =
      process.env.LARAVEL_AUTH_REGISTER_URL ||
      'http://127.0.0.1:8000/literaplus/auth/register';

    const response = await axios.post(
      registerUrl,
      { name, email, password },
      { headers: getInternalHeaders() }
    );

    if (!response.data || response.data.success !== true) {
      throw new Error(response.data?.message || 'Registrasi gagal.');
    }

    return response.data.data;
  } catch (error) {
    throw new Error(getErrorMessage(error, 'Registrasi gagal.'));
  }
}

async function syncMemberFromLaravel(user, provider = 'laravel_sync') {
  if (!user || !user.user_id || !user.email) {
    throw new Error('Data user Laravel tidak lengkap.');
  }

  let member = await Member.findOne({
    where: { user_id: user.user_id },
  });

  if (!member) {
    member = await Member.findOne({
      where: { email: user.email },
    });
  }

  const defaultLevelId = await getDefaultLevelId();

  if (!member) {
    const payload = onlyModelFields(Member, {
      user_id: user.user_id,
      name: user.name,
      email: user.email,
      password: null,
      auth_provider: provider,
      total_points: 0,
      member_level_id: defaultLevelId,
    });

    member = await Member.create(payload);
  } else {
    const payload = onlyModelFields(Member, {
      user_id: user.user_id,
      name: user.name,
      email: user.email,
      auth_provider: provider,
    });

    await member.update(payload);
  }

  return toSessionMember(member, user.role || 'user');
}

async function loginLocalMember({ email, password }) {
  const laravelUser = await verifyWithLaravel({ email, password });

  return syncMemberFromLaravel(laravelUser, 'laravel_login');
}

async function registerLocalMember({ name, email, password }) {
  const laravelUser = await registerToLaravel({ name, email, password });

  return syncMemberFromLaravel(laravelUser, 'literaplus_register');
}

async function findOrCreateFromSso({ user_id, name, email, role }) {
  return syncMemberFromLaravel(
    {
      user_id,
      name,
      email,
      role: role || 'user',
    },
    'laravel_sso'
  );
}

module.exports = {
  registerLocalMember,
  loginLocalMember,
  findOrCreateFromSso,
};