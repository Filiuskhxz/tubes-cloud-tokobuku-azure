const sequelize = require('../config/database');

const Member = require('./Member');
const MemberLevel = require('./MemberLevel');
const PointHistory = require('./PointHistory');
const Donation = require('./Donation');
const RewardBook = require('./RewardBook');
const RewardRedemption = require('./RewardRedemption');
const BarterBook = require('./BarterBook');
const BarterBookImage = require('./BarterBookImage');
const BarterOffer = require('./BarterOffer');
const BarterTransaction = require('./BarterTransaction');

Member.belongsTo(MemberLevel, {
  foreignKey: 'member_level_id',
  as: 'level',
});

MemberLevel.hasMany(Member, {
  foreignKey: 'member_level_id',
  as: 'members',
});

Member.hasMany(PointHistory, {
  foreignKey: 'member_id',
  as: 'pointHistories',
});

PointHistory.belongsTo(Member, {
  foreignKey: 'member_id',
  as: 'member',
});

Member.hasMany(Donation, {
  foreignKey: 'member_id',
  as: 'donations',
});

Donation.belongsTo(Member, {
  foreignKey: 'member_id',
  as: 'member',
});

RewardBook.hasMany(RewardRedemption, {
  foreignKey: 'reward_book_id',
  as: 'redemptions',
});

RewardRedemption.belongsTo(RewardBook, {
  foreignKey: 'reward_book_id',
  as: 'rewardBook',
});

Member.hasMany(RewardRedemption, {
  foreignKey: 'member_id',
  as: 'redemptions',
});

RewardRedemption.belongsTo(Member, {
  foreignKey: 'member_id',
  as: 'member',
});

BarterBook.hasMany(BarterBookImage, {
  foreignKey: 'barter_book_id',
  as: 'images',
});

BarterBookImage.belongsTo(BarterBook, {
  foreignKey: 'barter_book_id',
  as: 'book',
});

BarterOffer.belongsTo(BarterBook, {
  foreignKey: 'requested_book_id',
  as: 'requestedBook',
});

BarterOffer.belongsTo(BarterBook, {
  foreignKey: 'offered_book_id',
  as: 'offeredBook',
});

BarterTransaction.belongsTo(BarterOffer, {
  foreignKey: 'barter_offer_id',
  as: 'offer',
});

BarterTransaction.belongsTo(BarterBook, {
  foreignKey: 'book_a_id',
  as: 'bookA',
});

BarterTransaction.belongsTo(BarterBook, {
  foreignKey: 'book_b_id',
  as: 'bookB',
});

module.exports = {
  sequelize,
  Member,
  MemberLevel,
  PointHistory,
  Donation,
  RewardBook,
  RewardRedemption,
  BarterBook,
  BarterBookImage,
  BarterOffer,
  BarterTransaction,
};