const { DataTypes } = require('sequelize');
const sequelize = require('../config/database');

const BarterTransaction = sequelize.define('BarterTransaction', {
  barter_offer_id: {
    type: DataTypes.INTEGER,
    allowNull: false,
  },

  user_a_id: {
    type: DataTypes.INTEGER,
    allowNull: false,
  },

  user_b_id: {
    type: DataTypes.INTEGER,
    allowNull: false,
  },

  book_a_id: {
    type: DataTypes.INTEGER,
    allowNull: false,
  },

  book_b_id: {
    type: DataTypes.INTEGER,
    allowNull: false,
  },

  admin_status: {
    type: DataTypes.ENUM(
      'waiting_payment',
      'waiting_users_ship',
      'received_one_book',
      'received_both_books',
      'shipping_to_users',
      'completed',
      'cancelled'
    ),
    allowNull: false,
    defaultValue: 'waiting_payment',
  },

  service_fee: {
    type: DataTypes.INTEGER,
    allowNull: false,
    defaultValue: 5000,
  },

  payment_status: {
    type: DataTypes.ENUM(
      'unpaid',
      'paid',
      'expired',
      'failed'
    ),
    allowNull: false,
    defaultValue: 'unpaid',
  },

  payment_method: {
    type: DataTypes.STRING,
    allowNull: true,
  },

  paid_at: {
    type: DataTypes.DATE,
    allowNull: true,
  },

  payment_reference: {
    type: DataTypes.STRING,
    allowNull: true,
  },

  book_a_received_by_admin: {
    type: DataTypes.BOOLEAN,
    allowNull: false,
    defaultValue: false,
  },

  book_b_received_by_admin: {
    type: DataTypes.BOOLEAN,
    allowNull: false,
    defaultValue: false,
  },

  tracking_to_user_a: {
    type: DataTypes.STRING,
    allowNull: true,
  },

  tracking_to_user_b: {
    type: DataTypes.STRING,
    allowNull: true,
  },

  user_a_confirmed_received: {
    type: DataTypes.BOOLEAN,
    allowNull: false,
    defaultValue: false,
  },

  user_b_confirmed_received: {
    type: DataTypes.BOOLEAN,
    allowNull: false,
    defaultValue: false,
  },

  completed_at: {
    type: DataTypes.DATE,
    allowNull: true,
  },
}, {
  tableName: 'barter_transactions',
  underscored: true,
});

module.exports = BarterTransaction;