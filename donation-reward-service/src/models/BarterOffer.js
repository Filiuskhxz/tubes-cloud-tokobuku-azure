const { DataTypes } = require('sequelize');
const sequelize = require('../config/database');

const BarterOffer = sequelize.define('BarterOffer', {
  requested_book_id: {
    type: DataTypes.INTEGER,
    allowNull: false,
  },

  offered_book_id: {
    type: DataTypes.INTEGER,
    allowNull: false,
  },

  owner_id: {
    type: DataTypes.INTEGER,
    allowNull: false,
  },

  requester_id: {
    type: DataTypes.INTEGER,
    allowNull: false,
  },

  requester_name: {
    type: DataTypes.STRING,
    allowNull: false,
  },

  requester_email: {
    type: DataTypes.STRING,
    allowNull: false,
  },

  message: {
    type: DataTypes.TEXT,
    allowNull: true,
  },

  status: {
    type: DataTypes.ENUM('pending', 'accepted', 'rejected', 'cancelled'),
    allowNull: false,
    defaultValue: 'pending',
  },
}, {
  tableName: 'barter_offers',
  underscored: true,
});

module.exports = BarterOffer;