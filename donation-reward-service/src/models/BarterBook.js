const { DataTypes } = require('sequelize');
const sequelize = require('../config/database');

const BarterBook = sequelize.define('BarterBook', {
  user_id: {
    type: DataTypes.INTEGER,
    allowNull: false,
  },

  user_name: {
    type: DataTypes.STRING,
    allowNull: false,
  },

  user_email: {
    type: DataTypes.STRING,
    allowNull: false,
  },

  title: {
    type: DataTypes.STRING,
    allowNull: false,
  },

  author: {
    type: DataTypes.STRING,
    allowNull: true,
  },

  category: {
    type: DataTypes.STRING,
    allowNull: false,
  },

  condition: {
    type: DataTypes.ENUM('new', 'very_good', 'good', 'fair', 'damaged'),
    allowNull: false,
    defaultValue: 'good',
  },

  condition_description: {
    type: DataTypes.TEXT,
    allowNull: true,
  },

  description: {
    type: DataTypes.TEXT,
    allowNull: true,
  },

  wanted_category: {
    type: DataTypes.STRING,
    allowNull: true,
  },

  wanted_note: {
    type: DataTypes.TEXT,
    allowNull: true,
  },

  city: {
    type: DataTypes.STRING,
    allowNull: true,
  },

  address: {
    type: DataTypes.TEXT,
    allowNull: false,
  },

  phone: {
    type: DataTypes.STRING,
    allowNull: true,
  },

  status: {
    type: DataTypes.ENUM(
      'available',
      'on_negotiation',
      'accepted',
      'in_shipping_process',
      'completed',
      'cancelled'
    ),
    allowNull: false,
    defaultValue: 'available',
  },

  is_active: {
    type: DataTypes.BOOLEAN,
    allowNull: false,
    defaultValue: true,
  },
}, {
  tableName: 'barter_books',
  underscored: true,
});

module.exports = BarterBook;