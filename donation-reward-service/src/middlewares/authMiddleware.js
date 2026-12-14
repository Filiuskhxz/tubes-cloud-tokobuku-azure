function laravelUrl() {
  return (process.env.LARAVEL_APP_URL || 'http://127.0.0.1:8000').replace(/\/$/, '');
}

function setNoCache(res) {
  res.setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, private');
  res.setHeader('Pragma', 'no-cache');
  res.setHeader('Expires', '0');
}

function requireAuth(req, res, next) {
  setNoCache(res);

  if (!req.session || !req.session.member) {
    return res.redirect('/login');
  }

  if (req.session.member.role === 'admin') {
    return res.redirect(`${laravelUrl()}/admin/dashboard`);
  }

  return next();
}

function guestOnly(req, res, next) {
  setNoCache(res);

  if (req.session && req.session.member) {
    if (req.session.member.role === 'admin') {
      return res.redirect(`${laravelUrl()}/admin/dashboard`);
    }

    return res.redirect('/dashboard');
  }

  return next();
}

function requireAdmin(req, res, next) {
  setNoCache(res);

  if (!req.session || !req.session.member) {
    return res.redirect('/login');
  }

  return res.redirect(`${laravelUrl()}/admin/dashboard`);
}

module.exports = {
  requireAuth,
  guestOnly,
  requireAdmin,
};