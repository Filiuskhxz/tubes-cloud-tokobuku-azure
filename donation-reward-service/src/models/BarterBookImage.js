const { DataTypes } = require('sequelize');
const sequelize = require('../config/database');

const BarterBookImage = sequelize.define('BarterBookImage', {
  barter_book_id: {
    type: DataTypes.INTEGER,
    allowNull: false,
  },

  image_url: {
    type: DataTypes.STRING(500),
    allowNull: false,
  },
}, {
  tableName: 'barter_book_images',
  underscored: true,
});

module.exports = BarterBookImage;