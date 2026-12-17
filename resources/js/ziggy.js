const Ziggy = {
    url: 'http:\/\/127.0.0.1:8000',
    port: 8000,
    defaults: {},
    routes: {
        login: { uri: 'login', methods: ['GET', 'HEAD'] },
        'login.store': { uri: 'login', methods: ['POST'] },
        logout: { uri: 'logout', methods: ['POST'] },
        'password.request': {
            uri: 'forgot-password',
            methods: ['GET', 'HEAD'],
        },
        'password.reset': {
            uri: 'reset-password\/{token}',
            methods: ['GET', 'HEAD'],
            parameters: ['token'],
        },
        'password.email': { uri: 'forgot-password', methods: ['POST'] },
        'password.update': { uri: 'reset-password', methods: ['POST'] },
        register: { uri: 'register', methods: ['GET', 'HEAD'] },
        'register.store': { uri: 'register', methods: ['POST'] },
        'password.confirm': {
            uri: 'user\/confirm-password',
            methods: ['GET', 'HEAD'],
        },
        'password.confirmation': {
            uri: 'user\/confirmed-password-status',
            methods: ['GET', 'HEAD'],
        },
        'password.confirm.store': {
            uri: 'user\/confirm-password',
            methods: ['POST'],
        },
        'two-factor.login': {
            uri: 'two-factor-challenge',
            methods: ['GET', 'HEAD'],
        },
        'two-factor.login.store': {
            uri: 'two-factor-challenge',
            methods: ['POST'],
        },
        'two-factor.enable': {
            uri: 'user\/two-factor-authentication',
            methods: ['POST'],
        },
        'two-factor.confirm': {
            uri: 'user\/confirmed-two-factor-authentication',
            methods: ['POST'],
        },
        'two-factor.disable': {
            uri: 'user\/two-factor-authentication',
            methods: ['DELETE'],
        },
        'two-factor.qr-code': {
            uri: 'user\/two-factor-qr-code',
            methods: ['GET', 'HEAD'],
        },
        'two-factor.secret-key': {
            uri: 'user\/two-factor-secret-key',
            methods: ['GET', 'HEAD'],
        },
        'two-factor.recovery-codes': {
            uri: 'user\/two-factor-recovery-codes',
            methods: ['GET', 'HEAD'],
        },
        'two-factor.regenerate-recovery-codes': {
            uri: 'user\/two-factor-recovery-codes',
            methods: ['POST'],
        },
        'sanctum.csrf-cookie': {
            uri: 'sanctum\/csrf-cookie',
            methods: ['GET', 'HEAD'],
        },
        home: { uri: '\/', methods: ['GET', 'HEAD'] },
        about: { uri: 'about', methods: ['GET', 'HEAD'] },
        contact: { uri: 'contact', methods: ['GET', 'HEAD'] },
        faq: { uri: 'faq', methods: ['GET', 'HEAD'] },
        terms: { uri: 'terms-of-service', methods: ['GET', 'HEAD'] },
        privacy: { uri: 'privacy-policy', methods: ['GET', 'HEAD'] },
        'verification.notice': {
            uri: 'email\/verify',
            methods: ['GET', 'HEAD'],
        },
        'verification.verify': { uri: 'email\/verify', methods: ['POST'] },
        'verification.send': {
            uri: 'email\/verification-notification',
            methods: ['POST'],
        },
        'products.index': { uri: 'catalog', methods: ['GET', 'HEAD'] },
        'products.show': {
            uri: 'products\/{slug}\/{id}',
            methods: ['GET', 'HEAD'],
            parameters: ['slug', 'id'],
        },
        'categories.show': {
            uri: 'categories\/{slug}',
            methods: ['GET', 'HEAD'],
            parameters: ['slug'],
        },
        'brands.show': {
            uri: 'brands\/{slug}',
            methods: ['GET', 'HEAD'],
            parameters: ['slug'],
        },
        'products.search': { uri: 'search', methods: ['GET', 'HEAD'] },
        'products.promo': {
            uri: 'promo\/{id}',
            methods: ['GET', 'HEAD'],
            parameters: ['id'],
        },
        'cart.index': { uri: 'cart', methods: ['GET', 'HEAD'] },
        'cart.store': { uri: 'cart', methods: ['POST'] },
        'cart.update': {
            uri: 'cart\/{variantId}',
            methods: ['PATCH'],
            parameters: ['variantId'],
        },
        'cart.destroy': {
            uri: 'cart\/{variantId}',
            methods: ['DELETE'],
            parameters: ['variantId'],
        },
        'checkout.create': { uri: 'checkout', methods: ['GET', 'HEAD'] },
        'checkout.store': { uri: 'checkout', methods: ['POST'] },
        'checkout.success': {
            uri: 'checkout\/success',
            methods: ['GET', 'HEAD'],
        },
        dashboard: { uri: 'dashboard', methods: ['GET', 'HEAD'] },
        'account.index': { uri: 'my-account', methods: ['GET', 'HEAD'] },
        'wishlist.index': { uri: 'wishlist', methods: ['GET', 'HEAD'] },
        'wishlist.store': { uri: 'wishlist', methods: ['POST'] },
        'wishlist.destroy': {
            uri: 'wishlist\/{variant}',
            methods: ['DELETE'],
            parameters: ['variant'],
        },
        'wishlist.move-to-cart': {
            uri: 'wishlist\/{variant}\/move-to-cart',
            methods: ['POST'],
            parameters: ['variant'],
        },
        'wishlist.status': {
            uri: 'wishlist\/status',
            methods: ['GET', 'HEAD'],
        },
        'orders.index': { uri: 'orders', methods: ['GET', 'HEAD'] },
        'orders.cancel': {
            uri: 'orders\/{id}\/cancel',
            methods: ['POST'],
            parameters: ['id'],
        },
        'orders.return': {
            uri: 'orders\/{id}\/return',
            methods: ['POST'],
            parameters: ['id'],
        },
        'reviews.store': { uri: 'reviews', methods: ['POST'] },
        'skin-analysis.index': {
            uri: 'skin-analysis',
            methods: ['GET', 'HEAD'],
        },
        'skin-analysis.store': { uri: 'skin-analysis', methods: ['POST'] },
        'routine.index': { uri: 'my-routine', methods: ['GET', 'HEAD'] },
        'routine.store': { uri: 'routine', methods: ['POST'] },
        'routine.update': {
            uri: 'routine\/{id}',
            methods: ['PUT'],
            parameters: ['id'],
        },
        'routine.toggle': {
            uri: 'routine\/{id}\/toggle',
            methods: ['POST'],
            parameters: ['id'],
        },
        'routine.destroy': {
            uri: 'routine\/{id}',
            methods: ['DELETE'],
            parameters: ['id'],
        },
        'routine.destroy-group': {
            uri: 'routine\/group\/{id}',
            methods: ['DELETE'],
            parameters: ['id'],
        },
        'rewards.index': { uri: 'rewards', methods: ['GET', 'HEAD'] },
        'rewards.redeem': {
            uri: 'rewards\/{id}\/redeem',
            methods: ['POST'],
            parameters: ['id'],
        },
        'profile.edit': { uri: 'settings\/profile', methods: ['GET', 'HEAD'] },
        'profile.update': { uri: 'settings\/profile', methods: ['PATCH'] },
        'profile.destroy': { uri: 'settings\/profile', methods: ['DELETE'] },
        'user-password.edit': {
            uri: 'settings\/password',
            methods: ['GET', 'HEAD'],
        },
        'user-password.update': { uri: 'settings\/password', methods: ['PUT'] },
        'appearance.edit': {
            uri: 'settings\/appearance',
            methods: ['GET', 'HEAD'],
        },
        'admin.login': {
            uri: 'skinlab-center\/login',
            methods: ['GET', 'HEAD'],
        },
        'admin.login.submit': {
            uri: 'skinlab-center\/login',
            methods: ['POST'],
        },
        'admin.dashboard': {
            uri: 'skinlab-center\/dashboard',
            methods: ['GET', 'HEAD'],
        },
        'admin.categories.index': {
            uri: 'skinlab-center\/categories',
            methods: ['GET', 'HEAD'],
        },
        'admin.categories.store': {
            uri: 'skinlab-center\/categories',
            methods: ['POST'],
        },
        'admin.categories.update': {
            uri: 'skinlab-center\/categories\/{category}',
            methods: ['PUT', 'PATCH'],
            parameters: ['category'],
        },
        'admin.categories.destroy': {
            uri: 'skinlab-center\/categories\/{category}',
            methods: ['DELETE'],
            parameters: ['category'],
        },
        'admin.brands.index': {
            uri: 'skinlab-center\/brands',
            methods: ['GET', 'HEAD'],
        },
        'admin.brands.store': {
            uri: 'skinlab-center\/brands',
            methods: ['POST'],
        },
        'admin.brands.update': {
            uri: 'skinlab-center\/brands\/{brand}',
            methods: ['PUT', 'PATCH'],
            parameters: ['brand'],
        },
        'admin.brands.destroy': {
            uri: 'skinlab-center\/brands\/{brand}',
            methods: ['DELETE'],
            parameters: ['brand'],
        },
        'admin.products.index': {
            uri: 'skinlab-center\/products',
            methods: ['GET', 'HEAD'],
        },
        'admin.products.create': {
            uri: 'skinlab-center\/products\/create',
            methods: ['GET', 'HEAD'],
        },
        'admin.products.store': {
            uri: 'skinlab-center\/products',
            methods: ['POST'],
        },
        'admin.products.show': {
            uri: 'skinlab-center\/products\/{product}',
            methods: ['GET', 'HEAD'],
            parameters: ['product'],
        },
        'admin.products.edit': {
            uri: 'skinlab-center\/products\/{product}\/edit',
            methods: ['GET', 'HEAD'],
            parameters: ['product'],
        },
        'admin.products.update': {
            uri: 'skinlab-center\/products\/{product}',
            methods: ['PUT', 'PATCH'],
            parameters: ['product'],
        },
        'admin.products.destroy': {
            uri: 'skinlab-center\/products\/{product}',
            methods: ['DELETE'],
            parameters: ['product'],
        },
        'admin.banners.index': {
            uri: 'skinlab-center\/banners',
            methods: ['GET', 'HEAD'],
        },
        'admin.banners.store': {
            uri: 'skinlab-center\/banners',
            methods: ['POST'],
        },
        'admin.banners.update': {
            uri: 'skinlab-center\/banners\/{banner}',
            methods: ['PUT', 'PATCH'],
            parameters: ['banner'],
        },
        'admin.banners.destroy': {
            uri: 'skinlab-center\/banners\/{banner}',
            methods: ['DELETE'],
            parameters: ['banner'],
        },
        'admin.banners.toggle': {
            uri: 'skinlab-center\/banners\/{id}\/toggle',
            methods: ['POST'],
            parameters: ['id'],
        },
        'admin.rewards.index': {
            uri: 'skinlab-center\/rewards',
            methods: ['GET', 'HEAD'],
        },
        'admin.rewards.create': {
            uri: 'skinlab-center\/rewards\/create',
            methods: ['GET', 'HEAD'],
        },
        'admin.rewards.store': {
            uri: 'skinlab-center\/rewards',
            methods: ['POST'],
        },
        'admin.rewards.edit': {
            uri: 'skinlab-center\/rewards\/{reward}\/edit',
            methods: ['GET', 'HEAD'],
            parameters: ['reward'],
        },
        'admin.rewards.update': {
            uri: 'skinlab-center\/rewards\/{reward}',
            methods: ['PUT', 'PATCH'],
            parameters: ['reward'],
        },
        'admin.rewards.destroy': {
            uri: 'skinlab-center\/rewards\/{reward}',
            methods: ['DELETE'],
            parameters: ['reward'],
        },
        'admin.admin.customers.index': {
            uri: 'skinlab-center\/customers',
            methods: ['GET', 'HEAD'],
        },
        'admin.admin.customers.send-gift': {
            uri: 'skinlab-center\/customers\/send-gift',
            methods: ['POST'],
        },
        'admin.logout': { uri: 'skinlab-center\/logout', methods: ['POST'] },
        'admin.': {
            uri: 'skinlab-center\/storage\/{path}',
            methods: ['GET', 'HEAD'],
            wheres: { path: '.*' },
            parameters: ['path'],
        },
        'storage.local': {
            uri: 'storage\/{path}',
            methods: ['GET', 'HEAD'],
            wheres: { path: '.*' },
            parameters: ['path'],
        },
    },
};
if (typeof window !== 'undefined' && typeof window.Ziggy !== 'undefined') {
    Object.assign(Ziggy.routes, window.Ziggy.routes);
}
export { Ziggy };
