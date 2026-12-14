const crypto = require('crypto');

const {
  registerLocalMember,
  loginLocalMember,
  findOrCreateFromSso,
} = require('../services/authService');

function getLaravelUrl() {
  return (process.env.LARAVEL_APP_URL || 'http://127.0.0.1:8000').replace(/\/$/, '');
}

function getAppUrl() {
  return (process.env.APP_URL || 'http://localhost:3000').replace(/\/$/, '');
}

function getReturnTo(req) {
  return (
    req.query?.return_to ||
    req.query?.returnTo ||
    req.body?.return_to ||
    req.body?.returnTo ||
    req.session?.returnTo ||
    '/dashboard'
  );
}

function redirectAfterLogin(req, res, member) {
  return res.redirect(getReturnTo(req));
}

function base64UrlDecode(input) {
  let fixedInput = input.replace(/-/g, '+').replace(/_/g, '/');

  while (fixedInput.length % 4) {
    fixedInput += '=';
  }

  return Buffer.from(fixedInput, 'base64').toString('utf8');
}

function verifySsoToken(token) {
  if (!token || !token.includes('.')) {
    throw new Error('Token SSO tidak valid.');
  }

  const [payloadBase64, signature] = token.split('.');

  const secret = process.env.LITERAPLUS_SSO_SECRET || 'super-secret-literaplus-key';

  const expectedSignature = crypto
    .createHmac('sha256', secret)
    .update(payloadBase64)
    .digest('hex');

  const signatureBuffer = Buffer.from(signature);
  const expectedBuffer = Buffer.from(expectedSignature);

  if (
    signatureBuffer.length !== expectedBuffer.length ||
    !crypto.timingSafeEqual(signatureBuffer, expectedBuffer)
  ) {
    throw new Error('Signature SSO tidak valid.');
  }

  const payload = JSON.parse(base64UrlDecode(payloadBase64));

  if (!payload.exp || payload.exp < Math.floor(Date.now() / 1000)) {
    throw new Error('Token SSO sudah kedaluwarsa.');
  }

  return payload;
}

function makeGoogleUserId(googleSub) {
  const hash = crypto
    .createHash('sha256')
    .update(String(googleSub))
    .digest('hex');

  return Number.parseInt(hash.slice(0, 8), 16);
}

// ===============================
// LOGIN MANUAL
// ===============================

function showLogin(req, res) {
  return res.render('auth/login', {
    title: 'Masuk - LiteraPlus',
    error: req.query?.error || null,
    success: req.query?.success || null,
    returnTo: getReturnTo(req),
  });
}

async function login(req, res) {
  try {
    const email = req.body?.email;
    const password = req.body?.password;

    if (!email || !password) {
      return res.status(422).render('auth/login', {
        title: 'Masuk - LiteraPlus',
        error: 'Email dan password wajib diisi.',
        success: null,
        returnTo: getReturnTo(req),
      });
    }

    const member = await loginLocalMember({
      email,
      password,
    });

    req.session.member = member;

    return redirectAfterLogin(req, res, member);
  } catch (error) {
    return res.status(400).render('auth/login', {
      title: 'Masuk - LiteraPlus',
      error: error.message || 'Login gagal.',
      success: null,
      returnTo: getReturnTo(req),
    });
  }
}

// ===============================
// REGISTER MANUAL
// ===============================

function showRegister(req, res) {
  return res.render('auth/register', {
    title: 'Daftar - LiteraPlus',
    error: req.query?.error || null,
    success: req.query?.success || null,
    returnTo: getReturnTo(req),
  });
}

async function register(req, res) {
  try {
    const name = req.body?.name;
    const email = req.body?.email;
    const password = req.body?.password;
    const passwordConfirmation = req.body?.password_confirmation;

    if (!name || !email || !password || !passwordConfirmation) {
      return res.status(422).render('auth/register', {
        title: 'Daftar - LiteraPlus',
        error: 'Semua field wajib diisi.',
        success: null,
        returnTo: getReturnTo(req),
      });
    }

    if (password.length < 6) {
      return res.status(422).render('auth/register', {
        title: 'Daftar - LiteraPlus',
        error: 'Password minimal 6 karakter.',
        success: null,
        returnTo: getReturnTo(req),
      });
    }

    if (password !== passwordConfirmation) {
      return res.status(422).render('auth/register', {
        title: 'Daftar - LiteraPlus',
        error: 'Konfirmasi password tidak sesuai.',
        success: null,
        returnTo: getReturnTo(req),
      });
    }

    const member = await registerLocalMember({
      name,
      email,
      password,
      role: 'user',
    });

    req.session.member = member;

    return redirectAfterLogin(req, res, member);
  } catch (error) {
    return res.status(400).render('auth/register', {
      title: 'Daftar - LiteraPlus',
      error: error.message || 'Registrasi gagal.',
      success: null,
      returnTo: getReturnTo(req),
    });
  }
}

// ===============================
// GOOGLE LOGIN NODE LITERAPLUS
// ===============================

function googleRedirect(req, res) {
  const clientId = process.env.GOOGLE_CLIENT_ID;
  const callbackUrl = process.env.GOOGLE_CALLBACK_URL || `${getAppUrl()}/auth/google/callback`;

  if (!clientId) {
    return res.redirect('/login?error=GOOGLE_CLIENT_ID belum diatur di file .env LiteraPlus.');
  }

  const state = crypto.randomBytes(24).toString('hex');

  req.session.googleOAuthState = state;
  req.session.returnTo = getReturnTo(req);

  const params = new URLSearchParams({
    client_id: clientId,
    redirect_uri: callbackUrl,
    response_type: 'code',
    scope: 'openid email profile',
    access_type: 'offline',
    prompt: 'select_account',
    state,
  });

  return res.redirect(`https://accounts.google.com/o/oauth2/v2/auth?${params.toString()}`);
}

async function googleCallback(req, res) {
  try {
    const code = req.query?.code;
    const state = req.query?.state;

    const clientId = process.env.GOOGLE_CLIENT_ID;
    const clientSecret = process.env.GOOGLE_CLIENT_SECRET;
    const callbackUrl = process.env.GOOGLE_CALLBACK_URL || `${getAppUrl()}/auth/google/callback`;

    if (!clientId || !clientSecret) {
      return res.redirect('/login?error=Google OAuth belum lengkap. Cek GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET.');
    }

    if (!code) {
      return res.redirect('/login?error=Kode login Google tidak ditemukan.');
    }

    if (!state || state !== req.session.googleOAuthState) {
      return res.redirect('/login?error=State Google OAuth tidak valid. Coba login ulang.');
    }

    delete req.session.googleOAuthState;

    const tokenResponse = await fetch('https://oauth2.googleapis.com/token', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
      },
      body: new URLSearchParams({
        code,
        client_id: clientId,
        client_secret: clientSecret,
        redirect_uri: callbackUrl,
        grant_type: 'authorization_code',
      }),
    });

    const tokenData = await tokenResponse.json();

    if (!tokenResponse.ok) {
      console.error('GOOGLE TOKEN ERROR:', tokenData);

      return res.redirect('/login?error=Gagal mengambil token dari Google.');
    }

    const userInfoResponse = await fetch('https://www.googleapis.com/oauth2/v3/userinfo', {
      method: 'GET',
      headers: {
        Authorization: `Bearer ${tokenData.access_token}`,
      },
    });

    const googleUser = await userInfoResponse.json();

    if (!userInfoResponse.ok) {
      console.error('GOOGLE USERINFO ERROR:', googleUser);

      return res.redirect('/login?error=Gagal mengambil data akun Google.');
    }

    if (!googleUser.email) {
      return res.redirect('/login?error=Akun Google tidak memiliki email.');
    }

    const member = await findOrCreateFromSso({
      user_id: makeGoogleUserId(googleUser.sub),
      name: googleUser.name || googleUser.email.split('@')[0],
      email: googleUser.email,
      role: 'user',
    });

    req.session.member = member;

    return redirectAfterLogin(req, res, member);
  } catch (error) {
    console.error('GOOGLE CALLBACK ERROR:', error);

    return res.redirect('/login?error=Login Google LiteraPlus gagal.');
  }
}

// ===============================
// SSO DARI LARAVEL KE LITERAPLUS
// ===============================

async function ssoLogin(req, res) {
  try {
    const token = req.query?.token;

    if (!token) {
      return res.status(401).send('SSO token tidak ditemukan.');
    }

    const payload = verifySsoToken(token);

    const member = await findOrCreateFromSso({
      user_id: Number(payload.user_id),
      name: payload.name,
      email: payload.email,
      role: payload.role || 'user',
    });

    req.session.member = member;

    return redirectAfterLogin(req, res, member);
  } catch (error) {
    return res.status(401).send(`SSO Login gagal: ${error.message}`);
  }
}

// ===============================
// SESSION CHECK
// ===============================

function sessionStatus(req, res) {
  res.setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, private');
  res.setHeader('Pragma', 'no-cache');
  res.setHeader('Expires', '0');

  return res.json({
    authenticated: !!(req.session && req.session.member),
    member: req.session && req.session.member ? req.session.member : null,
  });
}

// ===============================
// LOGOUT
// ===============================

function logout(req, res) {
  res.setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, private');
  res.setHeader('Pragma', 'no-cache');
  res.setHeader('Expires', '0');

  if (!req.session) {
    return res.redirect(303, '/login?success=Berhasil logout dari LiteraPlus.');
  }

  req.session.member = null;

  req.session.destroy((error) => {
    if (error) {
      return res.redirect('/dashboard?error=Gagal logout dari LiteraPlus.');
    }

    res.clearCookie('connect.sid', {
      path: '/',
      httpOnly: true,
    });

    return res.redirect(303, '/login?success=Berhasil logout dari LiteraPlus.');
  });
}

module.exports = {
  showLogin,
  login,

  showRegister,
  register,

  googleRedirect,
  googleCallback,

  ssoLogin,
  sessionStatus,
  logout,
};