const { DataTypes } = require('sequelize');
const sequelize = require('../config/database');

const Member = sequelize.define('Member', {
  user_id: {
    type: DataTypes.INTEGER,
    allowNull: false,
    unique: true,
  },
  name: {
    type: DataTypes.STRING,
    allowNull: true,
  },
  email: {
    type: DataTypes.STRING,
    allowNull: true,
  },
  password: {
    type: DataTypes.STRING,
    allowNull: true,
  },

  auth_provider: {
    type: DataTypes.STRING,
    allowNull: false,
    defaultValue: 'local',
  },
  total_points: {
    type: DataTypes.INTEGER,
    allowNull: false,
    defaultValue: 0,
  },
  member_level_id: {
    type: DataTypes.INTEGER,
    allowNull: true,
  },
}, {
  tableName: 'members',
  underscored: true,
});

module.exports = Member;