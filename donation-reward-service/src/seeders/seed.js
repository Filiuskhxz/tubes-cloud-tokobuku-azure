require('dotenv').config();

const {
  sequelize,
  MemberLevel,
  RewardBook,
} = require('../models');

async function seed() {
  try {
    console.log('Seeder mulai dijalankan...');

    await sequelize.sync();

    const levels = [
      {
        name: 'Bronze',
        min_points: 0,
        bonus_percentage: 0,
        benefit: 'Poin normal dari setiap transaksi',
      },
      {
        name: 'Silver',
        min_points: 100,
        bonus_percentage: 5,
        benefit: 'Bonus poin 5% dari setiap pembelian',
      },
      {
        name: 'Gold',
        min_points: 300,
        bonus_percentage: 10,
        benefit: 'Bonus poin 10% dan akses promo khusus',
      },
      {
        name: 'Platinum',
        min_points: 700,
        bonus_percentage: 15,
        benefit: 'Bonus poin 15% dan reward eksklusif',
      },
    ];

    for (const level of levels) {
      const [data, created] = await MemberLevel.findOrCreate({
        where: { name: level.name },
        defaults: level,
      });

      console.log(created ? `Level dibuat: ${data.name}` : `Level sudah ada: ${data.name}`);
    }

    const rewardBooks = [
      {
        title: 'Atomic Habits',
        author: 'James Clear',
        required_points: 120,
        stock: 5,
        is_active: true,
      },
      {
        title: 'Laskar Pelangi',
        author: 'Andrea Hirata',
        required_points: 90,
        stock: 3,
        is_active: true,
      },
      {
        title: 'Filosofi Teras',
        author: 'Henry Manampiring',
        required_points: 150,
        stock: 2,
        is_active: true,
      },
      {
        title: 'Clean Code',
        author: 'Robert C. Martin',
        required_points: 250,
        stock: 1,
        is_active: true,
      },
    ];

    for (const book of rewardBooks) {
      const [data, created] = await RewardBook.findOrCreate({
        where: { title: book.title },
        defaults: book,
      });

      console.log(created ? `Reward book dibuat: ${data.title}` : `Reward book sudah ada: ${data.title}`);
    }

    console.log('Seeder berhasil dijalankan.');
    process.exit(0);
  } catch (error) {
    console.error('Seeder gagal:', error);
    process.exit(1);
  }
}

seed();