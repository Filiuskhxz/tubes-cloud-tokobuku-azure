const { DataTypes } = require('sequelize');
const sequelize = require('../config/database');

const MemberLevel = sequelize.define('MemberLevel', {
  name: {
    type: DataTypes.STRING,
    allowNull: false,
  },
  min_points: {
    type: DataTypes.INTEGER,
    allowNull: false,
    defaultValue: 0,
  },
  bonus_percentage: {
    type: DataTypes.INTEGER,
    allowNull: false,
    defaultValue: 0,
  },
  benefit: {
    type: DataTypes.TEXT,
    allowNull: true,
  },
}, {
  tableName: 'member_levels',
  underscored: true,
});

module.exports = MemberLevel;