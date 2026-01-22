# UI Vue.js - Sistem SPPG Management

UI responsif dengan tampilan seperti aplikasi Android menggunakan Vue.js 3 dan Tailwind CSS.

## Fitur UI

### 🎨 Design System
- **Material Design inspired** - Mengikuti prinsip Material Design
- **Android-like appearance** - Tampilan mirip aplikasi Android native
- **Responsive** - Optimized untuk mobile, tablet, dan desktop
- **Touch-friendly** - Semua elemen memiliki ukuran minimal 44x44px untuk touch

### 📱 Komponen UI

#### 1. Bottom Navigation
- Navigation bar tetap di bagian bawah
- 5 menu utama: Beranda, Belanja, Pembelian, Stok, Evaluasi
- Active state dengan warna biru
- Smooth transition

#### 2. Cards (AndroidCard)
- Rounded corners (12px)
- Subtle shadow
- Hover dan active states
- Clickable dengan ripple effect
- Padding yang konsisten

#### 3. Buttons (AndroidButton)
- 4 variants: primary, secondary, outline, text
- 3 sizes: sm, md, lg
- Loading state dengan spinner
- Disabled state
- Active scale animation

#### 4. Input Fields (AndroidInput)
- Clean design
- Focus ring dengan warna biru
- Error state dengan border merah
- Label dan hint text
- Icon support

### 🎯 Halaman yang Tersedia

1. **Dashboard**
   - Stat cards untuk saldo, invoice pending, shopping list, stok rendah
   - Quick actions
   - Recent activities

2. **Shopping Lists**
   - Daftar belanja dengan filter H-1, H-2, H-3, H-7
   - Generate shopping list
   - Status pending/purchased

3. **Purchases**
   - List semua pembelian
   - Tambah pembelian baru
   - Detail pembelian

4. **Stocks**
   - List semua bahan baku dengan stok
   - Search functionality
   - Warning untuk stok rendah

5. **Invoices**
   - List invoice dengan filter
   - Status: draft, sent, paid, overdue
   - Mark as paid

6. **Evaluations**
   - Tab: Sisa Porsi, Efisiensi Bahan, Break & Loss
   - Charts dan statistics
   - Period filter

7. **Daily Balance**
   - Real-time balance card
   - Pending transactions
   - Daily history

8. **Suppliers**
   - List semua supplier
   - Tambah supplier baru
   - Detail supplier

## Instalasi

```bash
# Install dependencies
npm install

# Run development server
npm run dev

# Build for production
npm run build
```

## Struktur File

```
resources/
├── js/
│   ├── App.vue              # Root component
│   ├── app.js               # Entry point
│   ├── router/
│   │   └── index.js         # Vue Router
│   ├── layouts/
│   │   └── MainLayout.vue   # Layout dengan bottom nav
│   ├── components/
│   │   ├── AndroidCard.vue
│   │   ├── AndroidButton.vue
│   │   └── AndroidInput.vue
│   └── pages/
│       ├── Dashboard.vue
│       ├── ShoppingLists.vue
│       ├── Purchases.vue
│       ├── Stocks.vue
│       ├── Invoices.vue
│       ├── Evaluations.vue
│       ├── DailyBalance.vue
│       └── Suppliers.vue
└── css/
    └── app.css             # Tailwind CSS
```

## Warna & Styling

### Color Palette
- **Primary**: Blue 600 (#2563EB)
- **Success**: Green 600 (#16A34A)
- **Warning**: Yellow 600 (#CA8A04)
- **Error**: Red 600 (#DC2626)
- **Gray Scale**: Gray 50-900

### Typography
- **Font**: Roboto (Android default)
- **Sizes**: xs (12px), sm (14px), base (16px), lg (18px), xl (20px), 2xl (24px)

### Spacing
- Mengikuti Material Design 8dp grid system
- Padding: 4px, 8px, 12px, 16px, 24px, 32px

### Shadows
- Card: `shadow-sm` (subtle)
- Hover: `shadow-md` (medium)
- Button: `shadow-sm` dengan color tint

## Best Practices

1. **Touch Targets**: Minimal 44x44px
2. **Loading States**: Selalu tampilkan loading indicator
3. **Error Handling**: Tampilkan error message yang jelas
4. **Empty States**: Tampilkan ilustrasi dan pesan ketika tidak ada data
5. **Responsive**: Test di berbagai ukuran layar

## Browser Support

- Chrome/Edge (latest)
- Firefox (latest)
- Safari (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Performance

- Lazy loading untuk routes
- Code splitting dengan dynamic imports
- Optimized images (jika ada)
- Minimal bundle size

## Next Steps

1. ✅ Basic UI components
2. ✅ Main pages
3. ⏳ Form modals
4. ⏳ Toast notifications
5. ⏳ Image upload
6. ⏳ Charts/Graphs
7. ⏳ PWA support
8. ⏳ Offline mode
