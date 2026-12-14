const { DataTypes } = require('sequelize');
const sequelize = require('../config/database');

const RewardRedemption = sequelize.define('RewardRedemption', {
  member_id: {
    type: DataTypes.INTEGER,
    allowNull: false,
  },
  user_id: {
    type: DataTypes.INTEGER,
    allowNull: false,
  },
  reward_book_id: {
    type: DataTypes.INTEGER,
    allowNull: false,
  },
  points_used: {
    type: DataTypes.INTEGER,
    allowNull: false,
  },
  status: {
    type: DataTypes.ENUM('pending', 'approved', 'completed', 'cancelled'),
    allowNull: false,
    defaultValue: 'pending',
  },
}, {
  tableName: 'reward_redemptions',
  underscored: true,
});

module.exports = RewardRedemption;