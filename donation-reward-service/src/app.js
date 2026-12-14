require('dotenv').config();

const express = require('express');
const cors = require('cors');
const path = require('path');
const methodOverride = require('method-override');
const session = require('express-session');

const { sequelize } = require('./models');

const rewardBookApiRoutes = require('./routes/rewardBookApiRoutes');
const adminDonationApiRoutes = require('./routes/adminDonationApiRoutes');
const apiRoutes = require('./routes/apiRoutes');
const authRoutes = require('./routes/authRoutes');
const webRoutes = require('./routes/webRoutes');
const barterRoutes = require('./routes/barterRoutes');

const app = express();
const PORT = process.env.APP_PORT || 3000;

// ===============================
// CRASH DEBUGGER
// ===============================

process.on('uncaughtException', (error) => {
  console.error('UNCAUGHT EXCEPTION:');
  console.error(error);
});

process.on('unhandledRejection', (reason) => {
  console.error('UNHANDLED REJECTION:');
  console.error(reason);
});

// ===============================
// VIEW ENGINE
// ===============================

app.set('view engine', 'ejs');
app.set('views', path.join(__dirname, 'views'));

// ===============================
// CORS
// ===============================

app.use(cors({
  origin: [
    process.env.LARAVEL_APP_URL || 'http://127.0.0.1:8000',
    process.env.APP_URL || 'http://localhost:3000',
  ],
  credentials: true,
}));

// ===============================
// STATIC FILES
// public kamu ada di src/public
// ===============================

app.use('/uploads', express.static(path.join(__dirname, 'public/uploads')));
app.use('/public', express.static(path.join(__dirname, 'public')));

// ===============================
// BODY PARSER
// ===============================

app.use(express.urlencoded({
  extended: true,
  limit: '10mb',
}));

app.use(express.json({
  limit: '10mb',
}));

app.use(methodOverride('_method'));

// ===============================
// SESSION
// ===============================

app.use(session({
  secret: process.env.SESSION_SECRET || 'literaplus-session-secret',
  resave: false,
  saveUninitialized: false,
  cookie: {
    httpOnly: true,
    maxAge: 1000 * 60 * 60 * 24,
  },
}));

// ===============================
// GLOBAL LOCALS
// ===============================

app.use((req, res, next) => {
  res.locals.authMember = req.session?.member || null;
  res.locals.currentPath = req.path;
  res.locals.laravelAppUrl = process.env.LARAVEL_APP_URL || 'http://127.0.0.1:8000';
  res.locals.appUrl = process.env.APP_URL || 'http://localhost:3000';
  next();
});

// ===============================
// ROOT
// ===============================

app.get('/', (req, res) => {
  if (req.session?.member) {
    return res.redirect('/dashboard');
  }

  return res.redirect('/login');
});

// ===============================
// REQUEST LOGGER
// ===============================

app.use((req, res, next) => {
  console.log(`>>> ${req.method} ${req.path}`);
  next();
});

// ===============================
// ROUTE MOUNTER
// ===============================

function mountRoute(prefix, name, routeModule) {
  console.log(`${name}:`, typeof routeModule);

  if (typeof routeModule !== 'function') {
    console.error(`ERROR: ${name} bukan router/function. Pastikan module.exports = router;`);
    process.exit(1);
  }

  app.use(prefix, routeModule);
}

// ===============================
// API ROUTES
// Route khusus harus lebih dulu dari apiRoutes
// ===============================

mountRoute('/api', 'rewardBookApiRoutes', rewardBookApiRoutes);
mountRoute('/api', 'adminDonationApiRoutes', adminDonationApiRoutes);
mountRoute('/api', 'apiRoutes', apiRoutes);

// ===============================
// WEB ROUTES
// ===============================

mountRoute('/', 'authRoutes', authRoutes);
mountRoute('/', 'webRoutes', webRoutes);
mountRoute('/', 'barterRoutes', barterRoutes);

// ===============================
// 404 HANDLER
// ===============================

app.use((req, res) => {
  return res.status(404).send('Halaman atau endpoint tidak ditemukan.');
});

// ===============================
// DATABASE & SERVER
// ===============================

async function startServer() {
  try {
    await sequelize.authenticate();
    console.log('Database authenticated');

    // Jangan pakai alter:true karena tabel barter sudah dibuat manual.
    await sequelize.sync();

    console.log('Database connected and synced');

    const server = app.listen(PORT, () => {
      console.log(`Reward service running on http://localhost:${PORT}`);
    });

    server.on('error', (error) => {
      if (error.code === 'EADDRINUSE') {
        console.error(`Port ${PORT} sudah dipakai. Matikan proses lama atau ganti APP_PORT di .env.`);
        process.exit(1);
      }

      console.error('Server failed to start:');
      console.error(error);
      process.exit(1);
    });
  } catch (error) {
    console.error('Database connection or sync failed:');
    console.error(error);
    process.exit(1);
  }
}

startServer();