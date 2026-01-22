# Setup UI Vue.js dengan Tailwind CSS

## Instalasi Dependencies

Jalankan perintah berikut untuk menginstall semua dependencies yang diperlukan:

```bash
npm install
```

Ini akan menginstall:
- Vue.js 3
- Vue Router 4
- @vitejs/plugin-vue
- Tailwind CSS 4
- Axios

## Menjalankan Development Server

Untuk menjalankan aplikasi dalam mode development:

```bash
npm run dev
```

Atau menggunakan Laravel dev command yang sudah include semua:

```bash
composer run dev
```

## Build untuk Production

Untuk build aplikasi untuk production:

```bash
npm run build
```

## Struktur Aplikasi

```
resources/
├── js/
│   ├── App.vue                 # Root component
│   ├── app.js                  # Entry point
│   ├── router/
│   │   └── index.js            # Vue Router configuration
│   ├── layouts/
│   │   └── MainLayout.vue      # Main layout dengan bottom navigation
│   ├── components/
│   │   ├── AndroidCard.vue     # Card component (Android-like)
│   │   ├── AndroidButton.vue   # Button component
│   │   └── AndroidInput.vue    # Input component
│   └── pages/
│       ├── Dashboard.vue        # Dashboard page
│       ├── ShoppingLists.vue    # Shopping list page
│       ├── Purchases.vue        # Purchases page
│       ├── Stocks.vue           # Stocks page
│       ├── Invoices.vue          # Invoices page
│       ├── Evaluations.vue       # Evaluations page
│       ├── DailyBalance.vue      # Daily balance page
│       └── Suppliers.vue         # Suppliers page
└── css/
    └── app.css                  # Tailwind CSS
```

## Fitur UI Android-like

### 1. Bottom Navigation
- Navigation bar di bagian bawah layar
- Icon dan label untuk setiap menu
- Active state dengan warna biru
- Smooth transition

### 2. Material Design Cards
- Rounded corners (rounded-xl)
- Shadow yang halus
- Hover dan active states
- Clickable cards dengan ripple effect

### 3. Buttons
- Multiple variants: primary, secondary, outline, text
- Loading state dengan spinner
- Disabled state
- Active scale animation

### 4. Input Fields
- Clean design dengan border
- Focus ring dengan warna biru
- Error state dengan border merah
- Hint text support

### 5. Responsive Design
- Mobile-first approach
- Touch-friendly (minimal 44x44px untuk touch targets)
- Smooth scrolling
- Optimized untuk berbagai ukuran layar

## Komponen yang Tersedia

### AndroidCard
```vue
<AndroidCard clickable padding="p-4" @click="handleClick">
  Content here
</AndroidCard>
```

### AndroidButton
```vue
<AndroidButton 
  variant="primary" 
  size="md" 
  :loading="isLoading"
  @click="handleClick"
>
  Button Text
</AndroidButton>
```

### AndroidInput
```vue
<AndroidInput
  v-model="value"
  label="Label"
  type="text"
  placeholder="Placeholder"
  :error="errorMessage"
  :required="true"
/>
```

## Routing

Aplikasi menggunakan Vue Router dengan history mode. Semua routes didefinisikan di `resources/js/router/index.js`.

Routes yang tersedia:
- `/` - Dashboard
- `/shopping-lists` - Daftar Belanja
- `/purchases` - Pembelian
- `/stocks` - Stok
- `/invoices` - Invoice
- `/evaluations` - Evaluasi
- `/daily-balance` - Neraca Keuangan
- `/suppliers` - Supplier

## API Integration

Aplikasi menggunakan Axios untuk API calls. Base URL sudah dikonfigurasi di `resources/js/bootstrap.js`:

```javascript
window.axios.defaults.baseURL = '/api';
```

Semua API calls menggunakan endpoint yang sudah didefinisikan di Laravel routes.

## Styling

Aplikasi menggunakan Tailwind CSS 4 dengan konfigurasi custom:
- Font: Roboto (Android default)
- Color scheme: Blue primary, dengan variasi untuk status
- Spacing: Mengikuti Material Design guidelines
- Shadows: Subtle shadows untuk depth

## Tips Development

1. **Hot Reload**: Perubahan pada Vue components akan langsung terlihat tanpa refresh
2. **DevTools**: Install Vue DevTools browser extension untuk debugging
3. **Responsive Testing**: Gunakan browser dev tools untuk test berbagai ukuran layar
4. **Performance**: Gunakan lazy loading untuk routes yang jarang diakses

## Troubleshooting

### Vue tidak ter-load
- Pastikan `npm install` sudah dijalankan
- Check console browser untuk error
- Pastikan Vite dev server berjalan

### Styling tidak muncul
- Pastikan Tailwind CSS sudah di-compile
- Check `resources/css/app.css` sudah di-import
- Clear browser cache

### API calls gagal
- Check network tab di browser dev tools
- Pastikan Laravel backend berjalan
- Check CORS settings jika diperlukan

## Next Steps

1. Tambahkan authentication (Laravel Sanctum)
2. Implement form validation
3. Tambahkan loading states yang lebih baik
4. Implement error handling global
5. Tambahkan toast notifications
6. Implement offline support (PWA)
