module.exports = {
  theme: {
    extend: {
      colors: {
        brand: {
          red: '#be0509',
          slate: '#7b7a84',
          light: '#c2c2c2',
          dark: '#111111',
          bg: '#ffffff',
          surface: '#fafafa',
        },
      },
      fontFamily: {
        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
        heading: ['"Zoho Puvi"', 'sans-serif'],
      },
      boxShadow: {
        glass: '0 8px 32px 0 rgba(17, 17, 17, 0.05)',
        glow: '0 0 30px -5px rgba(190, 5, 9, 0.4)',
        'glow-hover': '0 0 50px -5px rgba(190, 5, 9, 0.6)',
        premium: '0 20px 40px -10px rgba(17, 17, 17, 0.08)',
        card: '0 -15px 40px -10px rgba(0, 0, 0, 0.05)',
        stack: '0 -20px 50px rgba(0, 0, 0, 0.3)',
      },
    },
  },
};
