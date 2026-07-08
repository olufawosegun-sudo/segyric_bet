{{-- ============================================================ --}}
{{-- SEGYRICBET — Dynamic Mobile Quick Navigation System          --}}
{{-- Premium Bottom-Sheet Mobile Shortcuts Panel                 --}}
{{-- ============================================================ --}}

<script>
window.mobileQuickNav = () => ({
        // ===== PINNED NAV BAR ITEMS (editable, persisted) =====
        defaultPinned: [
            { key: 'sports-all-sports', label: 'Sport', icon: 'fa-futbol', color: 'accent' },
            { key: 'sports-live', label: 'Live Betting', icon: 'fa-tower-broadcast', color: 'premium-red' },
            { key: 'games-slots', label: 'Games', icon: 'fa-gamepad', color: 'gold' },
            { key: 'virtuals-virtual-football', label: 'Virtuals', icon: 'fa-vr-cardboard', color: 'electric-purple' },
            { key: 'casino-live-casino', label: 'Casino', icon: 'fa-gem', color: 'gold' },
            { key: 'promotions-jackpot', label: 'Jackpot', icon: 'fa-trophy', color: 'gold' },
            { key: 'wallet-booking-code', label: 'Booking Code', icon: 'fa-barcode', color: 'cyber-blue' },
            { key: 'results-todays-results', label: 'Results', icon: 'fa-list-check', color: 'cyber-blue' },
        ],
        pinnedItems: [],
        maxPinned: 8,

        // ===== STATE =====
        activeTab: 'sports-all-sports',
        shortcutsOpen: false,
        shortcutsTab: 'sports',
        editMode: false,
        isLoading: false,
        searchQuery: '',
        hasLiveMatches: true,
        liveCount: {{ \Illuminate\Support\Facades\DB::table('live_matches')->count() ?: 12 }},

        // ===== RECENTS & FAVORITES =====
        recents: [],
        favorites: [],

        // ===== TOUCH GESTURES (Vertical Bottom Sheet Pull Down) =====
        touchStartY: 0,
        touchStartX: 0,
        touchTranslateY: 0,
        isDragging: false,

        // ===== SHORTCUTS DRAG REORDER =====
        dragStartIndex: -1,
        isDraggingShortcut: false,
        longPressTimer: null,

        // ===== SCROLLSPY & CONTENT TOUCH SWIPING =====
        isScrollingToSection: false,
        contentStartX: 0,
        contentStartY: 0,

        // ===== ALL SHORTCUT ITEMS METADATA (COLLISION-FREE KEYS) =====
        allItems: [
            // SPORTS (Category: sports)
            { key: 'sports-football', label: 'Football', icon: 'fa-futbol', category: 'sports', live: true, color: 'accent' },
            { key: 'sports-basketball', label: 'Basketball', icon: 'fa-basketball', category: 'sports', live: true, color: 'accent' },
            { key: 'sports-tennis', label: 'Tennis', icon: 'fa-table-tennis-paddle-ball', category: 'sports', color: 'accent' },
            { key: 'sports-table-tennis', label: 'Table Tennis', icon: 'fa-table-tennis-paddle-ball', category: 'sports', color: 'accent' },
            { key: 'sports-volleyball', label: 'Volleyball', icon: 'fa-volleyball', category: 'sports', color: 'accent' },
            { key: 'sports-beach-volleyball', label: 'Beach Volleyball', icon: 'fa-volleyball', category: 'sports', color: 'accent' },
            { key: 'sports-cricket', label: 'Cricket', icon: 'fa-person-running', category: 'sports', live: true, color: 'accent' },
            { key: 'sports-baseball', label: 'Baseball', icon: 'fa-baseball', category: 'sports', color: 'accent' },
            { key: 'sports-american-football', label: 'American Football', icon: 'fa-football', category: 'sports', color: 'accent' },
            { key: 'sports-handball', label: 'Handball', icon: 'fa-hand-fist', category: 'sports', color: 'accent' },
            { key: 'sports-golf', label: 'Golf', icon: 'fa-golf-ball-tee', category: 'sports', color: 'accent' },
            { key: 'sports-formula-1', label: 'Formula 1', icon: 'fa-flag-checkered', category: 'sports', new: true, color: 'accent' },
            { key: 'sports-mma', label: 'MMA', icon: 'fa-hand-fist', category: 'sports', color: 'accent' },
            { key: 'sports-boxing', label: 'Boxing', icon: 'fa-hand-fist', category: 'sports', color: 'accent' },
            { key: 'sports-rugby', label: 'Rugby', icon: 'fa-football', category: 'sports', color: 'accent' },
            { key: 'sports-ice-hockey', label: 'Ice Hockey', icon: 'fa-hockey-puck', category: 'sports', live: true, color: 'accent' },
            { key: 'sports-snooker', label: 'Snooker', icon: 'fa-circle', category: 'sports', color: 'accent' },
            { key: 'sports-darts', label: 'Darts', icon: 'fa-bullseye', category: 'sports', color: 'accent' },
            { key: 'sports-badminton', label: 'Badminton', icon: 'fa-shuttle-space', category: 'sports', color: 'accent' },
            { key: 'sports-cycling', label: 'Cycling', icon: 'fa-bicycle', category: 'sports', color: 'accent' },
            { key: 'sports-futsal', label: 'Futsal', icon: 'fa-futbol', category: 'sports', color: 'accent' },
            { key: 'sports-efootball', label: 'eFootball', icon: 'fa-gamepad', category: 'sports', live: true, color: 'accent' },
            { key: 'sports-ebasketball', label: 'eBasketball', icon: 'fa-gamepad', category: 'sports', color: 'accent' },
            { key: 'sports-counter-strike', label: 'Counter Strike', icon: 'fa-crosshairs', category: 'sports', live: true, color: 'accent' },
            { key: 'sports-dota-2', label: 'Dota 2', icon: 'fa-d', category: 'sports', color: 'accent' },
            { key: 'sports-league-of-legends', label: 'League of Legends', icon: 'fa-l', category: 'sports', color: 'accent' },
            { key: 'sports-horse-racing', label: 'Horse Racing', icon: 'fa-horse', category: 'sports', color: 'accent' },
            { key: 'sports-greyhound-racing', label: 'Greyhound Racing', icon: 'fa-dog', category: 'sports', color: 'accent' },
            { key: 'sports-virtual-football', label: 'Virtual Football', icon: 'fa-futbol', category: 'sports', new: true, color: 'electric-purple' },
            { key: 'sports-virtual-basketball', label: 'Virtual Basketball', icon: 'fa-basketball', category: 'sports', color: 'electric-purple' },
            { key: 'sports-virtual-tennis', label: 'Virtual Tennis', icon: 'fa-table-tennis-paddle-ball', category: 'sports', color: 'electric-purple' },
            { key: 'sports-virtual-racing', label: 'Virtual Racing', icon: 'fa-flag-checkered', category: 'sports', color: 'electric-purple' },
            { key: 'sports-all-sports', label: 'All Sports', icon: 'fa-list', category: 'sports', color: 'accent' },

            // GAMES (Category: games)
            { key: 'games-aviator', label: 'Aviator', icon: 'fa-plane-departure', category: 'games', hot: true, color: 'gold' },
            { key: 'games-crash', label: 'Crash', icon: 'fa-rocket', category: 'games', new: true, color: 'gold' },
            { key: 'games-dice', label: 'Dice', icon: 'fa-dice', category: 'games', color: 'gold' },
            { key: 'games-mines', label: 'Mines', icon: 'fa-bomb', category: 'games', color: 'gold' },
            { key: 'games-plinko', label: 'Plinko', icon: 'fa-chart-simple', category: 'games', color: 'gold' },
            { key: 'games-penalty', label: 'Penalty', icon: 'fa-futbol', category: 'games', color: 'gold' },
            { key: 'games-roulette', label: 'Roulette', icon: 'fa-dharmachakra', category: 'games', color: 'gold' },
            { key: 'games-blackjack', label: 'Blackjack', icon: 'fa-clone', category: 'games', color: 'gold' },
            { key: 'games-poker', label: 'Poker', icon: 'fa-diamond', category: 'games', color: 'gold' },
            { key: 'games-baccarat', label: 'Baccarat', icon: 'fa-gem', category: 'games', color: 'gold' },
            { key: 'games-slots', label: 'Slots', icon: 'fa-clover', category: 'games', hot: true, color: 'gold' },
            { key: 'games-scratch-cards', label: 'Scratch Cards', icon: 'fa-file-lines', category: 'games', color: 'gold' },
            { key: 'games-fishing-games', label: 'Fishing Games', icon: 'fa-fish', category: 'games', color: 'gold' },
            { key: 'games-arcade-games', label: 'Arcade Games', icon: 'fa-gamepad', category: 'games', color: 'gold' },
            { key: 'games-instant-games', label: 'Instant Games', icon: 'fa-bolt', category: 'games', color: 'gold' },
            { key: 'games-lucky-wheel', label: 'Lucky Wheel', icon: 'fa-circle-notch', category: 'games', color: 'gold' },
            { key: 'games-live-casino', label: 'Live Casino', icon: 'fa-tower-broadcast', category: 'games', color: 'gold' },
            { key: 'games-trending-games', label: 'Trending Games', icon: 'fa-fire', category: 'games', color: 'gold' },
            { key: 'games-recently-played', label: 'Recently Played', icon: 'fa-clock-rotate-left', category: 'games', color: 'gold' },
            { key: 'games-favorites', label: 'Favorites', icon: 'fa-star', category: 'games', color: 'gold' },
            { key: 'games-continue-playing', label: 'Continue Playing', icon: 'fa-play', category: 'games', color: 'gold' },

            // VIRTUALS (Category: virtuals)
            { key: 'virtuals-virtual-football', label: 'Virtual Football', icon: 'fa-futbol', category: 'virtuals', color: 'electric-purple' },
            { key: 'virtuals-virtual-basketball', label: 'Virtual Basketball', icon: 'fa-basketball', category: 'virtuals', color: 'electric-purple' },
            { key: 'virtuals-virtual-racing', label: 'Virtual Racing', icon: 'fa-flag-checkered', category: 'virtuals', color: 'electric-purple' },
            { key: 'virtuals-virtual-tennis', label: 'Virtual Tennis', icon: 'fa-table-tennis-paddle-ball', category: 'virtuals', color: 'electric-purple' },
            { key: 'virtuals-virtual-horses', label: 'Virtual Horses', icon: 'fa-horse', category: 'virtuals', color: 'electric-purple' },
            { key: 'virtuals-virtual-greyhound', label: 'Virtual Greyhound', icon: 'fa-dog', category: 'virtuals', color: 'electric-purple' },
            { key: 'virtuals-virtual-cricket', label: 'Virtual Cricket', icon: 'fa-person-running', category: 'virtuals', color: 'electric-purple' },

            // CASINO (Category: casino)
            { key: 'casino-live-casino', label: 'Live Casino', icon: 'fa-tower-broadcast', category: 'casino', color: 'gold' },
            { key: 'casino-roulette', label: 'Roulette', icon: 'fa-dharmachakra', category: 'casino', color: 'gold' },
            { key: 'casino-blackjack', label: 'Blackjack', icon: 'fa-clone', category: 'casino', color: 'gold' },
            { key: 'casino-baccarat', label: 'Baccarat', icon: 'fa-gem', category: 'casino', color: 'gold' },
            { key: 'casino-poker', label: 'Poker', icon: 'fa-diamond', category: 'casino', color: 'gold' },
            { key: 'casino-slots', label: 'Slots', icon: 'fa-clover', category: 'casino', color: 'gold' },

            // MEDIA (Category: media)
            { key: 'media-highlights', label: 'Highlights', icon: 'fa-circle-play', category: 'media', color: 'cyber-blue' },
            { key: 'media-streams', label: 'Live Streams', icon: 'fa-tv', category: 'media', color: 'cyber-blue' },
            { key: 'media-news', label: 'Sports News', icon: 'fa-newspaper', category: 'media', color: 'cyber-blue' },
            { key: 'media-videos', label: 'Featured Videos', icon: 'fa-video', category: 'media', color: 'cyber-blue' },
            { key: 'media-centre', label: 'Match Centre', icon: 'fa-circle-nodes', category: 'media', color: 'cyber-blue' },

            // NUMBERS (Category: numbers)
            { key: 'numbers-lucky-numbers', label: 'Lucky Numbers', icon: 'fa-hashtag', category: 'numbers', color: 'cyber-blue' },
            { key: 'numbers-lottery', label: 'Lottery', icon: 'fa-ticket', category: 'numbers', color: 'cyber-blue' },
            { key: 'numbers-keno', label: 'Keno', icon: 'fa-n', category: 'numbers', color: 'cyber-blue' },
            { key: 'numbers-number-games', label: 'Number Games', icon: 'fa-dice-five', category: 'numbers', color: 'cyber-blue' },

            // PROMOTIONS (Category: promotions)
            { key: 'promotions-welcome-bonus', label: 'Welcome Bonus', icon: 'fa-gift', category: 'promotions', color: 'cyber-blue' },
            { key: 'promotions-vip-rewards', label: 'VIP Rewards', icon: 'fa-crown', category: 'promotions', color: 'gold' },
            { key: 'promotions-referral', label: 'Referral', icon: 'fa-users', category: 'promotions', color: 'cyber-blue' },
            { key: 'promotions-accumulator-bonus', label: 'Accumulator', icon: 'fa-plus', category: 'promotions', color: 'cyber-blue' },
            { key: 'promotions-cashback', label: 'Cashback', icon: 'fa-arrow-right-arrow-left', category: 'promotions', color: 'cyber-blue' },
            { key: 'promotions-mission-rewards', label: 'Missions', icon: 'fa-star', category: 'promotions', color: 'cyber-blue' },
            { key: 'promotions-tournament', label: 'Tournament', icon: 'fa-medal', category: 'promotions', color: 'cyber-blue' },
            { key: 'promotions-jackpot', label: 'Jackpot', icon: 'fa-trophy', category: 'promotions', color: 'gold' },
            { key: 'promotions-free-bets', label: 'Free Bets', icon: 'fa-ticket-simple', category: 'promotions', color: 'cyber-blue' },

            // RESULTS (Category: results)
            { key: 'results-todays-results', label: 'Today\'s Results', icon: 'fa-list-check', category: 'results', color: 'cyber-blue' },
            { key: 'results-live-results', label: 'Live Results', icon: 'fa-tower-broadcast', category: 'results', color: 'premium-red' },
            { key: 'results-statistics', label: 'Statistics', icon: 'fa-chart-simple', category: 'results', color: 'cyber-blue' },
            { key: 'results-league-tables', label: 'League Tables', icon: 'fa-table-list', category: 'results', color: 'cyber-blue' },
            { key: 'results-fixtures', label: 'Fixtures', icon: 'fa-calendar-days', category: 'results', color: 'cyber-blue' },
            { key: 'results-match-centre', label: 'Match Centre', icon: 'fa-circle-nodes', category: 'results', color: 'cyber-blue' },

            // WALLET (Category: wallet)
            { key: 'wallet-deposit', label: 'Deposit', icon: 'fa-arrow-down', category: 'wallet', color: 'accent' },
            { key: 'wallet-withdraw', label: 'Withdraw', icon: 'fa-arrow-up', category: 'wallet', color: 'accent' },
            { key: 'wallet-payment-methods', label: 'Payment Methods', icon: 'fa-credit-card', category: 'wallet', color: 'accent' },
            { key: 'wallet-transactions', label: 'Transactions', icon: 'fa-receipt', category: 'wallet', color: 'accent' },
            { key: 'wallet-bonus', label: 'Bonus Balance', icon: 'fa-wallet', category: 'wallet', color: 'accent' },
            { key: 'wallet-promotional', label: 'Promo Balance', icon: 'fa-wallet', category: 'wallet', color: 'accent' },
            { key: 'wallet-booking-code', label: 'Booking Code', icon: 'fa-barcode', category: 'wallet', color: 'cyber-blue' },

            // SUPPORT (Category: support)
            { key: 'support-live-chat', label: 'Live Chat', icon: 'fa-comments', category: 'support', live: true, color: 'accent' },
            { key: 'support-whatsapp', label: 'WhatsApp', icon: 'fa-phone', category: 'support', color: 'accent' },
            { key: 'support-telegram', label: 'Telegram', icon: 'fa-paper-plane', category: 'support', color: 'accent' },
            { key: 'support-email', label: 'Email', icon: 'fa-envelope', category: 'support', color: 'accent' },
            { key: 'support-help-centre', label: 'Help Centre', icon: 'fa-circle-question', category: 'support', color: 'accent' },
            { key: 'support-faqs', label: 'FAQs', icon: 'fa-circle-question', category: 'support', color: 'accent' },
            { key: 'support-responsible-gaming', label: 'Responsible', icon: 'fa-shield-halved', category: 'support', color: 'accent' },
            { key: 'support-contact-support', label: 'Contact Support', icon: 'fa-headset', category: 'support', color: 'accent' },

            // SETTINGS (Category: settings)
            { key: 'settings-language', label: 'Language', icon: 'fa-language', category: 'settings', color: 'accent' },
            { key: 'settings-odds-format', label: 'Odds Format', icon: 'fa-percent', category: 'settings', color: 'accent' },
            { key: 'settings-currency', label: 'Currency', icon: 'fa-coins', category: 'settings', color: 'accent' },
            { key: 'settings-appearance', label: 'Appearance', icon: 'fa-palette', category: 'settings', color: 'accent' },
            { key: 'settings-dark-mode', label: 'Dark Mode', icon: 'fa-moon', category: 'settings', color: 'accent' },
            { key: 'settings-light-mode', label: 'Light Mode', icon: 'fa-sun', category: 'settings', color: 'accent' },
            { key: 'settings-notifications', label: 'Notifications', icon: 'fa-bell', category: 'settings', color: 'accent' },
            { key: 'settings-security', label: 'Security', icon: 'fa-lock', category: 'settings', color: 'accent' },
            { key: 'settings-biometric-login', label: 'Biometric Login', icon: 'fa-fingerprint', category: 'settings', color: 'accent' },
        ],

        init() {
            // Load pinned items from localStorage or use defaults (using try-catch to prevent crashes)
            const saved = localStorage.getItem('segyric_pinned_nav');
            if (saved) {
                try { 
                    this.pinnedItems = JSON.parse(saved); 
                    if (!Array.isArray(this.pinnedItems)) {
                        this.pinnedItems = [...this.defaultPinned];
                    }
                } catch(e) { 
                    this.pinnedItems = [...this.defaultPinned]; 
                }
            } else {
                this.pinnedItems = [...this.defaultPinned];
            }

            // Load recents & favorites (using try-catch to prevent crashes)
            try {
                this.recents = JSON.parse(localStorage.getItem('segyric_recents'));
                if (!Array.isArray(this.recents)) {
                    this.recents = [
                        { key: 'sports-football', label: 'Football', icon: 'fa-futbol', category: 'sports', color: 'accent' },
                        { key: 'games-aviator', label: 'Aviator', icon: 'fa-plane-departure', category: 'games', color: 'gold' },
                        { key: 'promotions-welcome-bonus', label: 'Welcome Bonus', icon: 'fa-gift', category: 'promotions', color: 'cyber-blue' }
                    ];
                }
            } catch (e) {
                this.recents = [
                    { key: 'sports-football', label: 'Football', icon: 'fa-futbol', category: 'sports', color: 'accent' },
                    { key: 'games-aviator', label: 'Aviator', icon: 'fa-plane-departure', category: 'games', color: 'gold' },
                    { key: 'promotions-welcome-bonus', label: 'Welcome Bonus', icon: 'fa-gift', category: 'promotions', color: 'cyber-blue' }
                ];
            }

            try {
                this.favorites = JSON.parse(localStorage.getItem('segyric_favorites'));
                if (!Array.isArray(this.favorites)) {
                    this.favorites = ['sports-football', 'games-aviator'];
                }
            } catch (e) {
                this.favorites = ['sports-football', 'games-aviator'];
            }
            
            // Continue where user stopped
            this.shortcutsTab = localStorage.getItem('segyric_last_tab') || 'sports';

            // Android Back Button handler
            window.addEventListener('popstate', (event) => {
                if (this.shortcutsOpen) {
                    this.shortcutsOpen = false;
                    this.editMode = false;
                    document.body.style.overflow = '';
                }
            });
        },

        savePinned() {
            localStorage.setItem('segyric_pinned_nav', JSON.stringify(this.pinnedItems));
        },

        isPinned(key) {
            return this.pinnedItems.some(p => p.key === key);
        },

        pinItem(key, label, icon, color) {
            if (this.isPinned(key)) return;
            if (this.pinnedItems.length >= this.maxPinned) {
                this.pinnedItems.pop();
            }
            this.pinnedItems.push({ key, label, icon, color });
            this.savePinned();
        },

        unpinItem(key) {
            this.pinnedItems = this.pinnedItems.filter(p => p.key !== key);
            this.savePinned();
        },

        togglePin(key, label, icon, color) {
            if (this.isPinned(key)) {
                this.unpinItem(key);
            } else {
                this.pinItem(key, label, icon, color);
            }
        },

        resetPinned() {
            this.pinnedItems = [...this.defaultPinned];
            this.savePinned();
        },

        toggleFavorite(key) {
            if (this.favorites.includes(key)) {
                this.favorites = this.favorites.filter(k => k !== key);
            } else {
                this.favorites.push(key);
            }
            localStorage.setItem('segyric_favorites', JSON.stringify(this.favorites));
        },

        isFavorite(key) {
            return this.favorites.includes(key);
        },

        selectItem(item) {
            this.addToRecents(item);

            // 1. Pinned actions & Special keys
            if (item.key === 'wallet-booking-code') {
                this.closeShortcuts();
                window.dispatchEvent(new CustomEvent('open-ticket-checker'));
                return;
            }

            // 2. Settings Category
            if (item.category === 'settings') {
                if (item.key === 'settings-dark-mode') {
                    if (window.Alpine) Alpine.store('theme').setMode('dark');
                    return;
                }
                if (item.key === 'settings-light-mode') {
                    if (window.Alpine) Alpine.store('theme').setMode('light');
                    return;
                }
                if (item.key === 'settings-odds-format') {
                    let current = localStorage.getItem('segyric_odds_format') || 'decimal';
                    let next = current === 'decimal' ? 'fractional' : (current === 'fractional' ? 'american' : 'decimal');
                    localStorage.setItem('segyric_odds_format', next);
                    alert('Odds format changed to: ' + next.toUpperCase());
                    return;
                }
                if (item.key === 'settings-notifications') {
                    alert('Notification preferences updated.');
                    return;
                }
                if (item.key === 'settings-biometric-login') {
                    alert('Biometric authentication activated.');
                    return;
                }
                if (item.key === 'settings-appearance') {
                    this.closeShortcuts();
                    window.dispatchEvent(new CustomEvent('set-mobile-tab', { detail: 'me' }));
                    window.dispatchEvent(new CustomEvent('set-me-subsection', { detail: 'theme' }));
                    return;
                }
                this.closeShortcuts();
                window.dispatchEvent(new CustomEvent('set-mobile-tab', { detail: 'me' }));
                return;
            }

            // 3. Wallet Category
            if (item.category === 'wallet') {
                if (item.key === 'wallet-deposit') {
                    window.location.href = '{{ route("wallet.deposit") }}';
                    return;
                }
                if (item.key === 'wallet-withdraw') {
                    window.location.href = '{{ route("wallet.withdraw") }}';
                    return;
                }
                if (item.key === 'wallet-transactions' || item.key === 'wallet-payment-methods' || item.key === 'wallet-bonus' || item.key === 'wallet-promotional') {
                    window.location.href = '{{ route("wallet.history") }}';
                    return;
                }
            }

            // 4. Support Category
            if (item.category === 'support') {
                if (item.key === 'support-whatsapp') {
                    window.open('https://wa.me/segyric', '_blank');
                    return;
                }
                if (item.key === 'support-telegram') {
                    window.open('https://t.me/segyric', '_blank');
                    return;
                }
                this.closeShortcuts();
                window.dispatchEvent(new CustomEvent('set-mobile-tab', { detail: 'me' }));
                window.dispatchEvent(new CustomEvent('set-me-subsection', { detail: 'support' }));
                return;
            }

            // 5. Promotions Category
            if (item.category === 'promotions') {
                if (item.key === 'promotions-vip-rewards') {
                    this.closeShortcuts();
                    window.dispatchEvent(new CustomEvent('set-mobile-tab', { detail: 'me' }));
                    window.dispatchEvent(new CustomEvent('set-me-subsection', { detail: 'vip' }));
                    return;
                }
                this.closeShortcuts();
                window.dispatchEvent(new CustomEvent('set-mobile-tab', { detail: 'me' }));
                return;
            }

            // 6. Games, Casino, Numbers Categories
            if (item.category === 'games' || item.category === 'casino' || item.category === 'numbers') {
                this.closeShortcuts();
                window.dispatchEvent(new CustomEvent('set-mobile-tab', { detail: 'games' }));
                return;
            }

            // 7. Media Category
            if (item.category === 'media') {
                this.closeShortcuts();
                window.dispatchEvent(new CustomEvent('set-mobile-tab', { detail: 'sports' }));
                return;
            }

            // 8. Sports Category (and default)
            let basicKey = item.key.split('-').slice(1).join('-');
            this.selectFromGrid(basicKey, item.label, item.icon, item.color);
        },

        addToRecents(item) {
            this.recents = this.recents.filter(r => r.key !== item.key);
            this.recents.unshift({
                key: item.key,
                label: item.label,
                icon: item.icon,
                category: item.category,
                color: item.color
            });
            if (this.recents.length > 10) {
                this.recents = this.recents.slice(0, 10);
            }
            localStorage.setItem('segyric_recents', JSON.stringify(this.recents));
        },

        selectTab(key) {
            if (!key) return;
            let tabKey = key.split('-').slice(1).join('-');
            this.activeTab = key;
            this.shortcutsOpen = false;
            this.editMode = false;
            document.body.style.overflow = '';
            
            window.dispatchEvent(new CustomEvent('set-mobile-tab', { detail: 'home' }));
            
            let filterDetail = tabKey;
            if (tabKey === 'all-sports') {
                filterDetail = { sport: 'all', status: 'all' };
            } else if (tabKey === 'live') {
                filterDetail = { sport: 'all', status: 'live' };
            } else if (tabKey === 'virtual-sports') {
                filterDetail = { sport: 'virtual', status: 'all' };
            } else if (tabKey === 'jackpot') {
                filterDetail = { sport: 'jackpot', status: 'all' };
            }
            window.dispatchEvent(new CustomEvent('change-sport-filter', { detail: filterDetail }));
            window.dispatchEvent(new CustomEvent('quick-nav-change', { detail: { tab: tabKey } }));
        },

        selectFromGrid(key, label, icon, color) {
            this.activeTab = 'sports-' + key;
            this.closeShortcuts();
            
            window.dispatchEvent(new CustomEvent('set-mobile-tab', { detail: 'home' }));
            
            let filterDetail = key;
            if (key === 'all-sports') {
                filterDetail = { sport: 'all', status: 'all' };
            } else if (key === 'live') {
                filterDetail = { sport: 'all', status: 'live' };
            } else if (key === 'virtual' || key === 'virtual-sports') {
                filterDetail = { sport: 'virtual', status: 'all' };
            } else if (key === 'jackpot') {
                filterDetail = { sport: 'jackpot', status: 'all' };
            }
            window.dispatchEvent(new CustomEvent('change-sport-filter', { detail: filterDetail }));
            window.dispatchEvent(new CustomEvent('quick-nav-change', { detail: { tab: key, label } }));
        },

        isActive(key) { return this.activeTab === key; },

        openShortcuts() {
            this.shortcutsOpen = true;
            this.isLoading = true;
            document.body.style.overflow = 'hidden';
            window.history.pushState({ shortcutsOpen: true }, '');

            setTimeout(() => {
                this.isLoading = false;
                setTimeout(() => {
                    this.scrollToSection(this.shortcutsTab);
                }, 50);
            }, 350);
        },

        closeShortcuts() {
            this.shortcutsOpen = false;
            this.editMode = false;
            document.body.style.overflow = '';
            localStorage.setItem('segyric_last_tab', this.shortcutsTab);
        },

        toggleEdit() {
            this.editMode = !this.editMode;
        },

        // ===== VERTICAL PULL-DOWN TO DISMISS =====
        onTouchStart(e) {
            this.touchStartY = e.touches[0].clientY;
            this.touchStartX = e.touches[0].clientX;
            this.touchTranslateY = 0;
            this.isDragging = true;
        },
        onTouchMove(e) {
            if (!this.isDragging) return;
            let deltaY = e.touches[0].clientY - this.touchStartY;
            let deltaX = e.touches[0].clientX - this.touchStartX;

            const container = document.getElementById('drawer-scroll-container');
            if (container && container.scrollTop > 0) {
                this.touchTranslateY = 0;
                return;
            }

            if (deltaY > 0 && Math.abs(deltaY) > Math.abs(deltaX)) {
                this.touchTranslateY = deltaY;
                e.preventDefault();
            } else {
                this.touchTranslateY = 0;
            }
        },
        onTouchEnd(e) {
            this.isDragging = false;
            if (this.touchTranslateY > 120) {
                this.closeShortcuts();
            }
            this.touchTranslateY = 0;
        },

        // ===== HORIZONTAL DRAG AND DROP REORDER =====
        handleShortcutTouchStart(index, event) {
            this.touchStartX = event.touches[0].clientX;
            this.touchStartY = event.touches[0].clientY;

            if (this.editMode) {
                this.dragStartIndex = index;
                this.isDraggingShortcut = true;
                event.target.closest('.shortcut-drag-item').classList.add('opacity-50', 'scale-105');
            } else {
                this.longPressTimer = setTimeout(() => {
                    this.editMode = true;
                    if (navigator.vibrate) navigator.vibrate(50);
                }, 600);
            }
        },
        handleShortcutTouchMove(event) {
            if (!this.editMode) {
                let deltaX = event.touches[0].clientX - this.touchStartX;
                let deltaY = event.touches[0].clientY - this.touchStartY;
                if (Math.abs(deltaX) > 10 || Math.abs(deltaY) > 10) {
                    if (this.longPressTimer) clearTimeout(this.longPressTimer);
                }
                return;
            }

            if (!this.isDraggingShortcut || this.dragStartIndex === -1) return;
            const touch = event.touches[0];
            const el = document.elementFromPoint(touch.clientX, touch.clientY);
            if (!el) return;
            const targetItem = el.closest('.shortcut-drag-item');
            if (targetItem && targetItem.dataset.dragIdx !== undefined) {
                const targetIdx = parseInt(targetItem.dataset.dragIdx);
                if (targetIdx !== this.dragStartIndex) {
                    const item = this.pinnedItems[this.dragStartIndex];
                    this.pinnedItems.splice(this.dragStartIndex, 1);
                    this.pinnedItems.splice(targetIdx, 0, item);
                    this.dragStartIndex = targetIdx;
                    this.savePinned();
                }
            }
        },
        handleShortcutTouchEnd(event) {
            if (this.longPressTimer) clearTimeout(this.longPressTimer);
            this.dragStartIndex = -1;
            this.isDraggingShortcut = false;
            document.querySelectorAll('.shortcut-drag-item').forEach(el => {
                el.classList.remove('opacity-50', 'scale-105');
            });
        },

        // ===== SCROLLSPY CATEGORY TABS =====
        onContentScroll(e) {
            if (this.isScrollingToSection) return;
            const container = e.target;
            const sections = ['sports', 'games', 'virtuals', 'casino', 'media', 'numbers', 'promotions', 'results', 'wallet', 'support', 'settings'];
            let activeSec = 'sports';
            let minDiff = Infinity;

            sections.forEach(sec => {
                const el = document.getElementById('section-' + sec);
                if (el) {
                    const relativeTop = el.getBoundingClientRect().top - container.getBoundingClientRect().top;
                    const diff = Math.abs(relativeTop - 44);
                    if (diff < minDiff) {
                        minDiff = diff;
                        activeSec = sec;
                    }
                }
            });
            this.shortcutsTab = activeSec;
            this.scrollToTabBtn(activeSec);
        },
        scrollToSection(sec) {
            this.shortcutsTab = sec;
            const el = document.getElementById('section-' + sec);
            const container = document.getElementById('drawer-scroll-container');
            if (el && container) {
                this.isScrollingToSection = true;
                const topPos = el.getBoundingClientRect().top - container.getBoundingClientRect().top + container.scrollTop;
                container.scrollTo({
                    top: topPos - 40,
                    behavior: 'smooth'
                });
                setTimeout(() => { this.isScrollingToSection = false; }, 500);
            }
        },
        scrollToTabBtn(sec) {
            const btn = document.getElementById('tab-btn-' + sec);
            const row = document.getElementById('category-tabs-row');
            if (btn && row) {
                row.scrollTo({
                    left: btn.offsetLeft - row.clientWidth / 2 + btn.clientWidth / 2,
                    behavior: 'smooth'
                });
            }
        },
        onContentTouchStart(e) {
            this.contentStartX = e.touches[0].clientX;
            this.contentStartY = e.touches[0].clientY;
        },
        onContentTouchEnd(e) {
            if (this.editMode || this.isDragging || this.searchQuery) return;
            let deltaX = e.changedTouches[0].clientX - this.contentStartX;
            let deltaY = e.changedTouches[0].clientY - this.contentStartY;

            if (Math.abs(deltaX) > Math.abs(deltaY) && Math.abs(deltaX) > 60) {
                const tabs = ['sports', 'games', 'virtuals', 'casino', 'media', 'numbers', 'promotions', 'results', 'wallet', 'support', 'settings'];
                let currentIdx = tabs.indexOf(this.shortcutsTab);
                if (deltaX < 0) {
                    if (currentIdx < tabs.length - 1) {
                        this.scrollToSection(tabs[currentIdx + 1]);
                    }
                } else {
                    if (currentIdx > 0) {
                        this.scrollToSection(tabs[currentIdx - 1]);
                    }
                }
            }
        },

        // ===== INSTANT FILTERING =====
        get filteredItems() {
            if (!this.searchQuery) return [];
            const query = this.searchQuery.toLowerCase();
            return this.allItems.filter(i => i.label.toLowerCase().includes(query) || i.category.toLowerCase().includes(query));
        }
});
</script>

<div x-data="mobileQuickNav()" class="lg:hidden" 
     @change-sport-filter.window="activeTab = ($event.detail && typeof $event.detail === 'object' && $event.detail.sport) ? $event.detail.sport : $event.detail; if(activeTab === 'all') activeTab = 'sports-all-sports';"
     @open-mobile-shortcuts.window="openShortcuts()"
     @keydown.escape.window="closeShortcuts()">

    {{-- ========================================================================
         DYNAMIC QUICK-ACCESS NAV BAR — Rendered from pinnedItems
         ======================================================================== --}}
    <nav id="mobileQuickNavBar" class="fixed left-0 right-0 z-[38]"
         style="top: 64px; background: linear-gradient(180deg, rgba(10,14,30,0.97) 0%, rgba(8,12,26,0.99) 100%); backdrop-filter: blur(24px) saturate(1.5); -webkit-backdrop-filter: blur(24px) saturate(1.5); border-bottom: 1px solid rgba(255,255,255,0.05); box-shadow: 0 4px 20px rgba(0,0,0,0.4);">
        <div class="flex items-stretch">

            {{-- Dynamic pinned items --}}
            <template x-for="(item, idx) in pinnedItems" :key="item.key">
                <button @click="selectTab(item.key)"
                        class="flex-1 flex flex-col items-center justify-center gap-[2px] py-2 relative transition-all duration-300 min-w-0"
                        :class="{
                            'text-accent': item.color === 'accent' && isActive(item.key),
                            'text-premium-red': item.color === 'premium-red' && isActive(item.key),
                            'text-cyber-blue': item.color === 'cyber-blue' && isActive(item.key),
                            'text-electric-purple': item.color === 'electric-purple' && isActive(item.key),
                            'text-gold': item.color === 'gold' && isActive(item.key),
                            'text-text-secondary': !isActive(item.key)
                        }">
                    <div class="relative">
                        <i class="fa-solid text-[14px] transition-transform duration-300"
                           :class="[item.icon, isActive(item.key) ? 'scale-110' : '']"></i>
                        {{-- Live dot --}}
                        <template x-if="item.key === 'sports-live' && hasLiveMatches">
                            <span class="absolute -top-1 -right-1.5">
                                <span class="absolute w-2.5 h-2.5 rounded-full bg-premium-red/40 animate-ping"></span>
                                <span class="relative block w-[6px] h-[6px] rounded-full bg-premium-red ring-1 ring-deep-space"></span>
                            </span>
                        </template>
                    </div>
                    <span class="text-[8px] font-extrabold uppercase tracking-[0.04em] leading-none truncate max-w-full px-0.5"
                          x-text="item.label"></span>
                    {{-- Active underline --}}
                    <div class="absolute bottom-0 left-1/2 -translate-x-1/2 h-[2px] rounded-full transition-all duration-300"
                         :class="{
                             'w-6 opacity-100 bg-accent': item.color === 'accent' && isActive(item.key),
                             'w-6 opacity-100 bg-premium-red': item.color === 'premium-red' && isActive(item.key),
                             'w-6 opacity-100 bg-cyber-blue': item.color === 'cyber-blue' && isActive(item.key),
                             'w-6 opacity-100 bg-electric-purple': item.color === 'electric-purple' && isActive(item.key),
                             'w-6 opacity-100 bg-gold': item.color === 'gold' && isActive(item.key),
                             'w-0 opacity-0': !isActive(item.key)
                         }"></div>
                </button>
            </template>

            {{-- MORE button (always last, fixed) --}}
            <button @click="openShortcuts()"
                    class="flex-1 flex flex-col items-center justify-center gap-[2px] py-2 relative transition-all duration-300 min-w-0"
                    :class="shortcutsOpen ? 'text-accent' : 'text-text-secondary'">
                <i class="fa-solid fa-ellipsis text-[14px] transition-transform duration-300" :class="shortcutsOpen && 'scale-110'"></i>
                <span class="text-[8px] font-extrabold uppercase tracking-[0.04em] leading-none">More</span>
                <div class="absolute bottom-0 left-1/2 -translate-x-1/2 h-[2px] rounded-full bg-accent transition-all duration-300"
                     :class="shortcutsOpen ? 'w-6 opacity-100' : 'w-0 opacity-0'"></div>
            </button>

        </div>
    </nav>

    <div class="h-[44px]"></div>


    {{-- ========================================================================
         LUXURY SEGYRIC SHORTCUTS BOTTOM SHEET
         ======================================================================== --}}

    {{-- Dark overlay back --}}
    <div x-show="shortcutsOpen" @click="closeShortcuts()"
         class="fixed inset-0 z-[100] bg-black/70 backdrop-blur-[20px]"
         x-transition:enter="transition-opacity ease-out duration-400"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-in duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         x-cloak></div>

    {{-- Bottom Sheet Drawer --}}
    <div x-show="shortcutsOpen"
         x-transition:enter="transition transform ease-[cubic-bezier(0.16,1,0.3,1)] duration-500"
         x-transition:enter-start="translate-y-full"
         x-transition:enter-end="translate-y-0"
         x-transition:leave="transition transform ease-in duration-350"
         x-transition:leave-start="translate-y-0"
         x-transition:leave-end="translate-y-full"
         @touchstart="onTouchStart($event)"
         @touchmove="onTouchMove($event)"
         @touchend="onTouchEnd($event)"
         class="fixed bottom-0 left-0 right-0 z-[101] w-full h-[92%] flex flex-col bg-gradient-to-b from-[#0B0F1A]/95 via-[#111827]/98 to-[#0B0F1A]/95 rounded-t-[32px] border-t border-white/[0.08] shadow-[0_-10px_40px_rgba(0,0,0,0.8)] pointer-events-auto"
         :style="isDragging ? 'transform: translate3d(0, ' + touchTranslateY + 'px, 0); transition: none;' : ''"
         x-cloak>

        {{-- iOS Drag Handle Indicator --}}
        <div class="py-2.5 flex items-center justify-center cursor-row-resize flex-shrink-0">
            <div class="w-12 h-1 bg-white/20 rounded-full"></div>
        </div>

        {{-- STICKY HEADER --}}
        <div class="flex items-center justify-between px-4 pb-3 pt-1 sticky top-0 z-30 glass-premium bg-[#0B0F1A]/85 backdrop-blur-md border-b border-white/[0.05] shadow-lg flex-shrink-0">
            <div>
                <span class="text-[14px] font-display font-black text-white tracking-wide block">Segyric Hub</span>
                <span class="text-[9px] text-white/40 tracking-wider">Everything in one place</span>
            </div>
            <button @click="closeShortcuts()" class="w-7 h-7 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-white/80 active:scale-90 hover:bg-white/10 transition-all">
                <i class="fa-solid fa-xmark text-xs"></i>
            </button>
        </div>

        {{-- STICKY SEARCH BAR --}}
        <div class="px-4 py-2.5 bg-[#0B0F1A]/90 border-b border-white/[0.05] sticky top-[53px] z-[29] flex-shrink-0">
            <div class="relative flex items-center">
                <i class="fa-solid fa-magnifying-glass absolute left-3 text-white/40 text-xs"></i>
                <input type="text" 
                       x-model="searchQuery" 
                       placeholder="Search sports, games, promotions..." 
                       class="w-full bg-[#111827]/80 text-white placeholder-white/30 text-[10.5px] font-bold pl-8 pr-8 py-2 rounded-lg border border-white/[0.07] focus:outline-none focus:border-accent/40 focus:ring-1 focus:ring-accent/40 transition-all shadow-inner" />
                <button x-show="searchQuery" @click="searchQuery = ''" class="absolute right-2.5 w-5 h-5 rounded-full bg-white/10 flex items-center justify-center text-white/60 hover:text-white transition-colors">
                    <i class="fa-solid fa-xmark text-[9px]"></i>
                </button>
            </div>
        </div>

        {{-- SKELETON LOADERS (Opening) --}}
        <div x-show="isLoading" class="flex-1 overflow-y-auto px-4 py-4 space-y-6">
            <div class="space-y-3">
                <div class="h-3 w-24 bg-white/5 rounded animate-pulse"></div>
                <div class="flex gap-3">
                    <template x-for="i in 5">
                        <div class="flex flex-col items-center gap-1.5 flex-1">
                            <div class="w-10 h-10 rounded-full bg-white/5 animate-pulse"></div>
                            <div class="h-2 w-8 bg-white/5 rounded animate-pulse"></div>
                        </div>
                    </template>
                </div>
            </div>
            <div class="space-y-3">
                <div class="h-3 w-32 bg-white/5 rounded animate-pulse"></div>
                <div class="flex gap-3">
                    <div class="w-24 h-12 rounded-lg bg-white/5 animate-pulse"></div>
                    <div class="w-24 h-12 rounded-lg bg-white/5 animate-pulse"></div>
                    <div class="w-24 h-12 rounded-lg bg-white/5 animate-pulse"></div>
                </div>
            </div>
            <div class="h-8 bg-white/5 rounded animate-pulse"></div>
            <div class="grid grid-cols-4 gap-3">
                <template x-for="i in 12">
                    <div class="h-14 rounded-xl bg-white/5 animate-pulse"></div>
                </template>
            </div>
        </div>

        {{-- SEARCH RESULTS --}}
        <div x-show="!isLoading && searchQuery" class="flex-1 overflow-y-auto px-4 py-4">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[9px] font-black text-white/40 uppercase tracking-widest">Search Results</span>
                <span class="text-[9px] text-accent font-black" x-text="filteredItems.length + ' found'"></span>
            </div>
            <div class="space-y-2">
                <template x-for="item in filteredItems" :key="item.key">
                    <div class="glass-premium hover:border-accent/30 rounded-xl p-3 flex items-center justify-between transition-all active:scale-[0.98] cursor-pointer"
                         @click="selectItem(item)">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-white/[0.04] flex items-center justify-center border border-white/[0.05]">
                                <i class="fa-solid text-[13px] text-white" :class="item.icon"></i>
                            </div>
                            <div>
                                <p class="text-[11px] font-extrabold text-white" x-text="item.label"></p>
                                <span class="text-[7.5px] font-black text-white/30 uppercase tracking-wider" x-text="item.category"></span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <button @click.stop="toggleFavorite(item.key)" class="p-1 text-white/30 hover:text-gold-highlight transition-colors">
                                <i class="fa-star text-[10px]" :class="isFavorite(item.key) ? 'fa-solid text-gold-highlight' : 'fa-regular'"></i>
                            </button>
                            <i class="fa-solid fa-chevron-right text-white/20 text-[9px]"></i>
                        </div>
                    </div>
                </template>
                <template x-if="filteredItems.length === 0">
                    <div class="py-12 flex flex-col items-center justify-center text-center">
                        <div class="w-12 h-12 rounded-full bg-white/5 flex items-center justify-center mb-3">
                            <i class="fa-solid fa-magnifying-glass text-white/30 text-lg"></i>
                        </div>
                        <p class="text-[11px] font-bold text-white/60">No results matched your search</p>
                        <p class="text-[9px] text-white/30 mt-1">Try keywords like 'live', 'casino', 'slots', 'chat'</p>
                    </div>
                </template>
            </div>
        </div>

        {{-- DEFAULT SCROLL CONTAINER --}}
        <div id="drawer-scroll-container" 
             x-show="!isLoading && !searchQuery"
             @scroll.throttle.50ms="onContentScroll($event)"
             @touchstart="onContentTouchStart($event)"
             @touchend="onContentTouchEnd($event)"
             class="flex-1 overflow-y-auto relative pb-24"
             style="-webkit-overflow-scrolling: touch; scroll-behavior: smooth;">

            {{-- HOME SHORTCUTS CUSTOMIZER --}}
            <div class="glass-premium bg-[#111827]/40 border border-white/[0.04] rounded-2xl mx-3.5 mt-3.5 p-3.5 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-24 h-24 bg-accent/[0.015] rounded-full blur-xl pointer-events-none"></div>
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-1.5">
                        <i class="fa-solid fa-star text-accent text-[9px] animate-pulse"></i>
                        <span class="text-[10px] font-black uppercase tracking-wider text-white">Home Shortcuts</span>
                    </div>
                    <button @click="toggleEdit()"
                            class="px-2.5 py-0.5 rounded-full text-[9px] font-bold transition-all active:scale-95 border"
                            :class="editMode ? 'bg-[#FF4D67] text-white border-[#FF4D67] shadow-lg shadow-red-500/20' : 'bg-accent/15 text-accent border-accent/20'"
                            x-text="editMode ? 'Done' : 'Edit'"></button>
                </div>

                {{-- Horizontal shortcuts list --}}
                <div class="flex items-center gap-3.5 overflow-x-auto pb-1.5 select-none no-scrollbar"
                     @touchmove.passive="handleShortcutTouchMove($event)"
                     @touchend="handleShortcutTouchEnd($event)">
                    <template x-for="(item, idx) in pinnedItems" :key="'pinned-' + item.key">
                        <div class="shortcut-drag-item flex flex-col items-center gap-1 flex-shrink-0 relative w-[48px] py-1 transition-all"
                             :data-drag-idx="idx"
                             @touchstart="handleShortcutTouchStart(idx, $event)"
                             @touchmove="handleShortcutTouchMove($event)"
                             @touchend="handleShortcutTouchEnd($event)">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center bg-white/[0.03] border border-white/[0.05] shadow-inner relative"
                                 :class="editMode ? 'ring-1 ring-white/10' : ''">
                                <i class="fa-solid text-[13px] text-white/80" :class="item.icon"></i>
                                <template x-if="editMode">
                                    <button @click.stop="unpinItem(item.key)"
                                            class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-premium-red flex items-center justify-center shadow-lg active:scale-90 transition-transform">
                                        <i class="fa-solid fa-minus text-white text-[7px]"></i>
                                    </button>
                                </template>
                            </div>
                            <span class="text-[8px] font-bold text-white/50 text-center leading-none mt-1 truncate max-w-full" x-text="item.label"></span>
                        </div>
                    </template>

                    <template x-if="pinnedItems.length === 0">
                        <div class="w-full py-4 text-center">
                            <p class="text-[8.5px] text-white/30 font-bold">No shortcuts pinned. Tap Edit to customize!</p>
                        </div>
                    </template>
                </div>

                {{-- Hint in Edit Mode --}}
                <div x-show="editMode" class="mt-2.5 text-center py-1 bg-white/[0.02] rounded-lg border border-white/[0.03]">
                    <p class="text-[7.5px] font-bold text-white/40">
                        Drag to reorder · Tap <i class="fa-solid fa-plus text-accent text-[6px]"></i> or <i class="fa-solid fa-check text-[6px] text-accent"></i> below · Max 8
                    </p>
                </div>
                <div x-show="!editMode" class="mt-1.5 text-center">
                    <p class="text-[6.5px] font-bold text-white/20">Long-press shortcuts to trigger Edit mode</p>
                </div>
            </div>

            {{-- RECENTLY VISITED --}}
            <template x-if="recents.length > 0">
                <div class="mx-3.5 mt-4">
                    <span class="text-[8px] font-black uppercase text-white/40 tracking-widest pl-1 mb-2 block">Recently Visited</span>
                    <div class="flex gap-2 overflow-x-auto no-scrollbar pb-1">
                        <template x-for="item in recents" :key="'recent-' + item.key">
                            <button @click="selectItem(item)" 
                                    class="flex items-center gap-2 px-3 py-2 rounded-xl bg-white/[0.02] border border-white/[0.04] flex-shrink-0 active:scale-[0.97] transition-all">
                                <i class="fa-solid text-[10px] text-white/60" :class="item.icon"></i>
                                <span class="text-[9px] font-extrabold text-white/80" x-text="item.label"></span>
                            </button>
                        </template>
                    </div>
                </div>
            </template>

            {{-- FAVORITE SHORTCUTS --}}
            <div class="mx-3.5 mt-4">
                <span class="text-[8px] font-black uppercase text-white/40 tracking-widest pl-1 mb-2 block">My Favorites</span>
                <div class="flex gap-2 overflow-x-auto no-scrollbar pb-1">
                    <template x-for="item in allItems.filter(i => isFavorite(i.key))" :key="'fav-' + item.key">
                        <button @click="selectItem(item)" 
                                class="flex items-center gap-2 px-3 py-2 rounded-xl bg-gradient-to-r from-gold-highlight/[0.03] to-white/[0.02] border border-gold-highlight/[0.1] flex-shrink-0 active:scale-[0.97] transition-all">
                            <i class="fa-solid fa-star text-[9px] text-gold-highlight"></i>
                            <span class="text-[9px] font-extrabold text-white/95" x-text="item.label"></span>
                        </button>
                    </template>
                    <template x-if="allItems.filter(i => isFavorite(i.key)).length === 0">
                        <div class="w-full py-2 bg-white/[0.01] rounded-xl border border-dashed border-white/[0.05] text-center">
                            <span class="text-[8px] text-white/30 font-bold">Star any shortcuts below to add them here!</span>
                        </div>
                    </template>
                </div>
            </div>

            {{-- STICKY CATEGORY TABS INSIDE SCROLL CONTAINER --}}
            <div id="category-tabs-row" 
                 class="sticky top-0 z-20 mt-5 py-2.5 px-3.5 flex gap-2 overflow-x-auto no-scrollbar bg-[#0B0F1A]/95 backdrop-blur-md border-y border-white/[0.05] shadow-lg">
                <template x-for="sec in [
                    { k: 'sports', l: 'Sports' },
                    { k: 'games', l: 'Games' },
                    { k: 'virtuals', l: 'Virtuals' },
                    { k: 'casino', l: 'Casino' },
                    { k: 'media', l: 'Media' },
                    { k: 'numbers', l: 'Numbers' },
                    { k: 'promotions', l: 'Promotions' },
                    { k: 'results', l: 'Results' },
                    { k: 'wallet', l: 'Wallet' },
                    { k: 'support', l: 'Support' },
                    { k: 'settings', l: 'Settings' }
                ]" :key="sec.k">
                    <button :id="'tab-btn-' + sec.k"
                            @click="scrollToSection(sec.k)"
                            class="px-3.5 py-1.5 rounded-full text-[9.5px] font-extrabold transition-all duration-300 flex-shrink-0 border"
                            :class="shortcutsTab === sec.k ? 'bg-accent/15 text-accent border-accent/25 shadow-[0_0_8px_rgba(0,255,136,0.15)]' : 'bg-white/[0.02] text-white/40 border-white/[0.04]'">
                        <span x-text="sec.l"></span>
                    </button>
                </template>
            </div>

            {{-- GRID SECTIONS --}}
            <div class="relative mt-2">

                {{-- SPORTS GRID SECTION --}}
                <div id="section-sports" class="pt-4 px-3.5">
                    <div class="flex items-center gap-2 mb-3 px-1">
                        <i class="fa-solid fa-futbol text-accent text-[10px]"></i>
                        <h3 class="text-[10px] font-black uppercase tracking-wider text-white/80">Sports</h3>
                    </div>
                    <div class="grid grid-cols-4 gap-2">
                        <template x-for="item in allItems.filter(i => i.category === 'sports')" :key="item.key">
                            <button @click="editMode ? togglePin(item.key, item.label, item.icon, item.color) : selectItem(item)"
                                    class="flex flex-col items-center justify-center p-2 rounded-xl relative overflow-hidden transition-all duration-200 border border-white/[0.03] bg-white/[0.02] hover:bg-white/[0.04] aspect-square active:scale-90 cursor-pointer"
                                    :class="activeTab === item.key ? 'bg-white/10 border-white/10 shadow-[0_0_15px_rgba(0,255,136,0.1)]' : ''">
                                
                                <div x-show="!editMode" @click.stop="toggleFavorite(item.key)" class="absolute top-1 right-1 p-0.5 text-white/20 hover:text-gold-highlight transition-colors">
                                    <i class="fa-star text-[7px]" :class="isFavorite(item.key) ? 'fa-solid text-gold-highlight' : 'fa-regular'"></i>
                                </div>

                                <div class="w-9 h-9 rounded-full flex items-center justify-center transition-all relative"
                                     :class="isPinned(item.key) ? 'bg-accent/25 ring-1 ring-accent/40' : 'bg-white/[0.03]'">
                                    <i class="fa-solid text-[13px]" :class="[item.icon, isPinned(item.key) ? 'text-accent' : 'text-white/60']"></i>

                                    <template x-if="item.live">
                                        <span class="absolute -top-0.5 -right-0.5 flex h-2 w-2">
                                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-premium-red/80 opacity-75"></span>
                                            <span class="relative inline-flex rounded-full h-2 w-2 bg-premium-red"></span>
                                        </span>
                                    </template>
                                    <template x-if="item.new">
                                        <span class="absolute -top-1 -right-1 px-[2px] py-[0.5px] rounded bg-accent text-[4px] text-deep-space font-black leading-none uppercase tracking-wide">New</span>
                                    </template>
                                </div>
                                <span class="text-[8px] font-bold text-center leading-tight tracking-tight text-white/60 truncate max-w-full mt-1.5"
                                      :class="isPinned(item.key) ? 'text-accent font-black' : ''"
                                      x-text="item.label"></span>

                                <template x-if="editMode">
                                    <div class="absolute inset-0 bg-[#0B0F1A]/70 flex items-center justify-center">
                                        <div class="w-5 h-5 rounded-full flex items-center justify-center text-[8px]"
                                             :class="isPinned(item.key) ? 'bg-accent text-deep-space' : 'bg-white/20 text-white'">
                                            <i class="fa-solid" :class="isPinned(item.key) ? 'fa-check' : 'fa-plus'"></i>
                                        </div>
                                    </div>
                                </template>
                            </button>
                        </template>
                    </div>
                </div>

                {{-- GAMES GRID SECTION --}}
                <div id="section-games" class="pt-6 px-3.5">
                    <div class="flex items-center gap-2 mb-3 px-1">
                        <i class="fa-solid fa-gamepad text-gold text-[10px]"></i>
                        <h3 class="text-[10px] font-black uppercase tracking-wider text-white/80">Games</h3>
                    </div>
                    <div class="grid grid-cols-4 gap-2">
                        <template x-for="item in allItems.filter(i => i.category === 'games')" :key="item.key">
                            <button @click="editMode ? togglePin(item.key, item.label, item.icon, item.color) : selectItem(item)"
                                    class="flex flex-col items-center justify-center p-2 rounded-xl relative overflow-hidden transition-all duration-200 border border-white/[0.03] bg-white/[0.02] hover:bg-white/[0.04] aspect-square active:scale-90 cursor-pointer"
                                    :class="activeTab === item.key ? 'bg-white/10 border-white/10 shadow-[0_0_15px_rgba(255,215,0,0.1)]' : ''">

                                <div x-show="!editMode" @click.stop="toggleFavorite(item.key)" class="absolute top-1 right-1 p-0.5 text-white/20 hover:text-gold-highlight transition-colors">
                                    <i class="fa-star text-[7px]" :class="isFavorite(item.key) ? 'fa-solid text-gold-highlight' : 'fa-regular'"></i>
                                </div>

                                <div class="w-9 h-9 rounded-full flex items-center justify-center transition-all relative"
                                     :class="isPinned(item.key) ? 'bg-gold/25 ring-1 ring-gold/40' : 'bg-white/[0.03]'">
                                    <i class="fa-solid text-[13px]" :class="[item.icon, isPinned(item.key) ? 'text-gold' : 'text-white/60']"></i>

                                    <template x-if="item.hot">
                                        <span class="absolute -top-1 -right-1 px-[2.5px] py-[0.5px] rounded bg-premium-red text-[4.5px] text-white font-black leading-none uppercase tracking-wide">Hot</span>
                                    </template>
                                    <template x-if="item.new">
                                        <span class="absolute -top-1 -right-1 px-[2.5px] py-[0.5px] rounded bg-gold text-[4.5px] text-deep-space font-black leading-none uppercase tracking-wide">New</span>
                                    </template>
                                </div>
                                <span class="text-[8px] font-bold text-center leading-tight tracking-tight text-white/60 truncate max-w-full mt-1.5"
                                      :class="isPinned(item.key) ? 'text-gold font-black' : ''"
                                      x-text="item.label"></span>

                                <template x-if="editMode">
                                    <div class="absolute inset-0 bg-[#0B0F1A]/70 flex items-center justify-center">
                                        <div class="w-5 h-5 rounded-full flex items-center justify-center text-[8px]"
                                             :class="isPinned(item.key) ? 'bg-gold text-deep-space' : 'bg-white/20 text-white'">
                                            <i class="fa-solid" :class="isPinned(item.key) ? 'fa-check' : 'fa-plus'"></i>
                                        </div>
                                    </div>
                                </template>
                            </button>
                        </template>
                    </div>
                </div>

                {{-- VIRTUALS GRID SECTION --}}
                <div id="section-virtuals" class="pt-6 px-3.5">
                    <div class="flex items-center gap-2 mb-3 px-1">
                        <i class="fa-solid fa-vr-cardboard text-electric-purple text-[10px]"></i>
                        <h3 class="text-[10px] font-black uppercase tracking-wider text-white/80">Virtuals</h3>
                    </div>
                    <div class="grid grid-cols-4 gap-2">
                        <template x-for="item in allItems.filter(i => i.category === 'virtuals')" :key="item.key">
                            <button @click="editMode ? togglePin(item.key, item.label, item.icon, item.color) : selectItem(item)"
                                    class="flex flex-col items-center justify-center p-2 rounded-xl relative overflow-hidden transition-all duration-200 border border-white/[0.03] bg-white/[0.02] hover:bg-white/[0.04] aspect-square active:scale-90 cursor-pointer"
                                    :class="activeTab === item.key ? 'bg-white/10 border-white/10 shadow-[0_0_15px_rgba(139,92,246,0.1)]' : ''">

                                <div x-show="!editMode" @click.stop="toggleFavorite(item.key)" class="absolute top-1 right-1 p-0.5 text-white/20 hover:text-gold-highlight transition-colors">
                                    <i class="fa-star text-[7px]" :class="isFavorite(item.key) ? 'fa-solid text-gold-highlight' : 'fa-regular'"></i>
                                </div>

                                <div class="w-9 h-9 rounded-full flex items-center justify-center transition-all relative"
                                     :class="isPinned(item.key) ? 'bg-electric-purple/25 ring-1 ring-electric-purple/40' : 'bg-white/[0.03]'">
                                    <i class="fa-solid text-[13px]" :class="[item.icon, isPinned(item.key) ? 'text-electric-purple' : 'text-white/60']"></i>
                                </div>
                                <span class="text-[8px] font-bold text-center leading-tight tracking-tight text-white/60 truncate max-w-full mt-1.5"
                                      :class="isPinned(item.key) ? 'text-electric-purple font-black' : ''"
                                      x-text="item.label"></span>

                                <template x-if="editMode">
                                    <div class="absolute inset-0 bg-[#0B0F1A]/70 flex items-center justify-center">
                                        <div class="w-5 h-5 rounded-full flex items-center justify-center text-[8px]"
                                             :class="isPinned(item.key) ? 'bg-electric-purple text-white' : 'bg-white/20 text-white'">
                                            <i class="fa-solid" :class="isPinned(item.key) ? 'fa-check' : 'fa-plus'"></i>
                                        </div>
                                    </div>
                                </template>
                            </button>
                        </template>
                    </div>
                </div>

                {{-- CASINO GRID SECTION --}}
                <div id="section-casino" class="pt-6 px-3.5">
                    <div class="flex items-center gap-2 mb-3 px-1">
                        <i class="fa-solid fa-gem text-gold text-[10px]"></i>
                        <h3 class="text-[10px] font-black uppercase tracking-wider text-white/80">Casino</h3>
                    </div>
                    <div class="grid grid-cols-4 gap-2">
                        <template x-for="item in allItems.filter(i => i.category === 'casino')" :key="item.key">
                            <button @click="editMode ? togglePin(item.key, item.label, item.icon, item.color) : selectItem(item)"
                                    class="flex flex-col items-center justify-center p-2 rounded-xl relative overflow-hidden transition-all duration-200 border border-white/[0.03] bg-white/[0.02] hover:bg-white/[0.04] aspect-square active:scale-90 cursor-pointer"
                                    :class="activeTab === item.key ? 'bg-white/10 border-white/10 shadow-[0_0_15px_rgba(255,215,0,0.1)]' : ''">

                                <div x-show="!editMode" @click.stop="toggleFavorite(item.key)" class="absolute top-1 right-1 p-0.5 text-white/20 hover:text-gold-highlight transition-colors">
                                    <i class="fa-star text-[7px]" :class="isFavorite(item.key) ? 'fa-solid text-gold-highlight' : 'fa-regular'"></i>
                                </div>

                                <div class="w-9 h-9 rounded-full flex items-center justify-center transition-all relative"
                                     :class="isPinned(item.key) ? 'bg-gold/25 ring-1 ring-gold/40' : 'bg-white/[0.03]'">
                                    <i class="fa-solid text-[13px]" :class="[item.icon, isPinned(item.key) ? 'text-gold' : 'text-white/60']"></i>
                                </div>
                                <span class="text-[8px] font-bold text-center leading-tight tracking-tight text-white/60 truncate max-w-full mt-1.5"
                                      :class="isPinned(item.key) ? 'text-gold font-black' : ''"
                                      x-text="item.label"></span>

                                <template x-if="editMode">
                                    <div class="absolute inset-0 bg-[#0B0F1A]/70 flex items-center justify-center">
                                        <div class="w-5 h-5 rounded-full flex items-center justify-center text-[8px]"
                                             :class="isPinned(item.key) ? 'bg-gold text-deep-space' : 'bg-white/20 text-white'">
                                            <i class="fa-solid" :class="isPinned(item.key) ? 'fa-check' : 'fa-plus'"></i>
                                        </div>
                                    </div>
                                </template>
                            </button>
                        </template>
                    </div>
                </div>

                {{-- MEDIA GRID SECTION --}}
                <div id="section-media" class="pt-6 px-3.5">
                    <div class="flex items-center gap-2 mb-3 px-1">
                        <i class="fa-solid fa-play text-cyber-blue text-[10px]"></i>
                        <h3 class="text-[10px] font-black uppercase tracking-wider text-white/80">Media</h3>
                    </div>
                    <div class="grid grid-cols-4 gap-2">
                        <template x-for="item in allItems.filter(i => i.category === 'media')" :key="item.key">
                            <button @click="editMode ? togglePin(item.key, item.label, item.icon, item.color) : selectItem(item)"
                                    class="flex flex-col items-center justify-center p-2 rounded-xl relative overflow-hidden transition-all duration-200 border border-white/[0.03] bg-white/[0.02] hover:bg-white/[0.04] aspect-square active:scale-90 cursor-pointer"
                                    :class="activeTab === item.key ? 'bg-white/10 border-white/10 shadow-[0_0_15px_rgba(0,229,255,0.1)]' : ''">

                                <div x-show="!editMode" @click.stop="toggleFavorite(item.key)" class="absolute top-1 right-1 p-0.5 text-white/20 hover:text-gold-highlight transition-colors">
                                    <i class="fa-star text-[7px]" :class="isFavorite(item.key) ? 'fa-solid text-gold-highlight' : 'fa-regular'"></i>
                                </div>

                                <div class="w-9 h-9 rounded-full flex items-center justify-center transition-all relative"
                                     :class="isPinned(item.key) ? 'bg-cyber-blue/25 ring-1 ring-cyber-blue/40' : 'bg-white/[0.03]'">
                                    <i class="fa-solid text-[13px]" :class="[item.icon, isPinned(item.key) ? 'text-cyber-blue' : 'text-white/60']"></i>
                                </div>
                                <span class="text-[8px] font-bold text-center leading-tight tracking-tight text-white/60 truncate max-w-full mt-1.5"
                                      :class="isPinned(item.key) ? 'text-cyber-blue font-black' : ''"
                                      x-text="item.label"></span>

                                <template x-if="editMode">
                                    <div class="absolute inset-0 bg-[#0B0F1A]/70 flex items-center justify-center">
                                        <div class="w-5 h-5 rounded-full flex items-center justify-center text-[8px]"
                                             :class="isPinned(item.key) ? 'bg-cyber-blue text-deep-space' : 'bg-white/20 text-white'">
                                            <i class="fa-solid" :class="isPinned(item.key) ? 'fa-check' : 'fa-plus'"></i>
                                        </div>
                                    </div>
                                </template>
                            </button>
                        </template>
                    </div>
                </div>

                {{-- NUMBERS GRID SECTION --}}
                <div id="section-numbers" class="pt-6 px-3.5">
                    <div class="flex items-center gap-2 mb-3 px-1">
                        <i class="fa-solid fa-hashtag text-cyber-blue text-[10px]"></i>
                        <h3 class="text-[10px] font-black uppercase tracking-wider text-white/80">Numbers</h3>
                    </div>
                    <div class="grid grid-cols-4 gap-2">
                        <template x-for="item in allItems.filter(i => i.category === 'numbers')" :key="item.key">
                            <button @click="editMode ? togglePin(item.key, item.label, item.icon, item.color) : selectItem(item)"
                                    class="flex flex-col items-center justify-center p-2 rounded-xl relative overflow-hidden transition-all duration-200 border border-white/[0.03] bg-white/[0.02] hover:bg-white/[0.04] aspect-square active:scale-90 cursor-pointer"
                                    :class="activeTab === item.key ? 'bg-white/10 border-white/10 shadow-[0_0_15px_rgba(0,229,255,0.1)]' : ''">

                                <div x-show="!editMode" @click.stop="toggleFavorite(item.key)" class="absolute top-1 right-1 p-0.5 text-white/20 hover:text-gold-highlight transition-colors">
                                    <i class="fa-star text-[7px]" :class="isFavorite(item.key) ? 'fa-solid text-gold-highlight' : 'fa-regular'"></i>
                                </div>

                                <div class="w-9 h-9 rounded-full flex items-center justify-center transition-all relative"
                                     :class="isPinned(item.key) ? 'bg-cyber-blue/25 ring-1 ring-cyber-blue/40' : 'bg-white/[0.03]'">
                                    <i class="fa-solid text-[13px]" :class="[item.icon, isPinned(item.key) ? 'text-cyber-blue' : 'text-white/60']"></i>
                                </div>
                                <span class="text-[8px] font-bold text-center leading-tight tracking-tight text-white/60 truncate max-w-full mt-1.5"
                                      :class="isPinned(item.key) ? 'text-cyber-blue font-black' : ''"
                                      x-text="item.label"></span>

                                <template x-if="editMode">
                                    <div class="absolute inset-0 bg-[#0B0F1A]/70 flex items-center justify-center">
                                        <div class="w-5 h-5 rounded-full flex items-center justify-center text-[8px]"
                                             :class="isPinned(item.key) ? 'bg-cyber-blue text-deep-space' : 'bg-white/20 text-white'">
                                            <i class="fa-solid" :class="isPinned(item.key) ? 'fa-check' : 'fa-plus'"></i>
                                        </div>
                                    </div>
                                </template>
                            </button>
                        </template>
                    </div>
                </div>

                {{-- PROMOTIONS GRID SECTION --}}
                <div id="section-promotions" class="pt-6 px-3.5">
                    <div class="flex items-center gap-2 mb-3 px-1">
                        <i class="fa-solid fa-gift text-cyber-blue text-[10px]"></i>
                        <h3 class="text-[10px] font-black uppercase tracking-wider text-white/80">Promotions</h3>
                    </div>
                    <div class="grid grid-cols-4 gap-2">
                        <template x-for="item in allItems.filter(i => i.category === 'promotions')" :key="item.key">
                            <button @click="editMode ? togglePin(item.key, item.label, item.icon, item.color) : selectItem(item)"
                                    class="flex flex-col items-center justify-center p-2 rounded-xl relative overflow-hidden transition-all duration-200 border border-white/[0.03] bg-white/[0.02] hover:bg-white/[0.04] aspect-square active:scale-90 cursor-pointer"
                                    :class="activeTab === item.key ? 'bg-white/10 border-white/10 shadow-[0_0_15px_rgba(0,229,255,0.1)]' : ''">

                                <div x-show="!editMode" @click.stop="toggleFavorite(item.key)" class="absolute top-1 right-1 p-0.5 text-white/20 hover:text-gold-highlight transition-colors">
                                    <i class="fa-star text-[7px]" :class="isFavorite(item.key) ? 'fa-solid text-gold-highlight' : 'fa-regular'"></i>
                                </div>

                                <div class="w-9 h-9 rounded-full flex items-center justify-center transition-all relative"
                                     :class="isPinned(item.key) ? 'bg-cyber-blue/25 ring-1 ring-cyber-blue/40' : 'bg-white/[0.03]'">
                                    <i class="fa-solid text-[13px]" :class="[item.icon, isPinned(item.key) ? 'text-cyber-blue' : 'text-white/60']"></i>
                                </div>
                                <span class="text-[8px] font-bold text-center leading-tight tracking-tight text-white/60 truncate max-w-full mt-1.5"
                                      :class="isPinned(item.key) ? 'text-cyber-blue font-black' : ''"
                                      x-text="item.label"></span>

                                <template x-if="editMode">
                                    <div class="absolute inset-0 bg-[#0B0F1A]/70 flex items-center justify-center">
                                        <div class="w-5 h-5 rounded-full flex items-center justify-center text-[8px]"
                                             :class="isPinned(item.key) ? 'bg-cyber-blue text-deep-space' : 'bg-white/20 text-white'">
                                            <i class="fa-solid" :class="isPinned(item.key) ? 'fa-check' : 'fa-plus'"></i>
                                        </div>
                                    </div>
                                </template>
                            </button>
                        </template>
                    </div>
                </div>

                {{-- RESULTS GRID SECTION --}}
                <div id="section-results" class="pt-6 px-3.5">
                    <div class="flex items-center gap-2 mb-3 px-1">
                        <i class="fa-solid fa-list-check text-cyber-blue text-[10px]"></i>
                        <h3 class="text-[10px] font-black uppercase tracking-wider text-white/80">Results</h3>
                    </div>
                    <div class="grid grid-cols-4 gap-2">
                        <template x-for="item in allItems.filter(i => i.category === 'results')" :key="item.key">
                            <button @click="editMode ? togglePin(item.key, item.label, item.icon, item.color) : selectItem(item)"
                                    class="flex flex-col items-center justify-center p-2 rounded-xl relative overflow-hidden transition-all duration-200 border border-white/[0.03] bg-white/[0.02] hover:bg-white/[0.04] aspect-square active:scale-90 cursor-pointer"
                                    :class="activeTab === item.key ? 'bg-white/10 border-white/10 shadow-[0_0_15px_rgba(0,229,255,0.1)]' : ''">

                                <div x-show="!editMode" @click.stop="toggleFavorite(item.key)" class="absolute top-1 right-1 p-0.5 text-white/20 hover:text-gold-highlight transition-colors">
                                    <i class="fa-star text-[7px]" :class="isFavorite(item.key) ? 'fa-solid text-gold-highlight' : 'fa-regular'"></i>
                                </div>

                                <div class="w-9 h-9 rounded-full flex items-center justify-center transition-all relative"
                                     :class="isPinned(item.key) ? 'bg-cyber-blue/25 ring-1 ring-cyber-blue/40' : 'bg-white/[0.03]'">
                                    <i class="fa-solid text-[13px]" :class="[item.icon, isPinned(item.key) ? 'text-cyber-blue' : 'text-white/60']"></i>
                                </div>
                                <span class="text-[8px] font-bold text-center leading-tight tracking-tight text-white/60 truncate max-w-full mt-1.5"
                                      :class="isPinned(item.key) ? 'text-cyber-blue font-black' : ''"
                                      x-text="item.label"></span>

                                <template x-if="editMode">
                                    <div class="absolute inset-0 bg-[#0B0F1A]/70 flex items-center justify-center">
                                        <div class="w-5 h-5 rounded-full flex items-center justify-center text-[8px]"
                                             :class="isPinned(item.key) ? 'bg-cyber-blue text-deep-space' : 'bg-white/20 text-white'">
                                            <i class="fa-solid" :class="isPinned(item.key) ? 'fa-check' : 'fa-plus'"></i>
                                        </div>
                                    </div>
                                </template>
                            </button>
                        </template>
                    </div>
                </div>

                {{-- WALLET GRID SECTION --}}
                <div id="section-wallet" class="pt-6 px-3.5">
                    <div class="flex items-center gap-2 mb-3 px-1">
                        <i class="fa-solid fa-wallet text-accent text-[10px]"></i>
                        <h3 class="text-[10px] font-black uppercase tracking-wider text-white/80">Wallet</h3>
                    </div>
                    <div class="grid grid-cols-4 gap-2">
                        <template x-for="item in allItems.filter(i => i.category === 'wallet')" :key="item.key">
                            <button @click="editMode ? togglePin(item.key, item.label, item.icon, item.color) : selectItem(item)"
                                    class="flex flex-col items-center justify-center p-2 rounded-xl relative overflow-hidden transition-all duration-200 border border-white/[0.03] bg-white/[0.02] hover:bg-white/[0.04] aspect-square active:scale-90 cursor-pointer"
                                    :class="activeTab === item.key ? 'bg-white/10 border-white/10 shadow-[0_0_15px_rgba(0,255,136,0.1)]' : ''">

                                <div x-show="!editMode" @click.stop="toggleFavorite(item.key)" class="absolute top-1 right-1 p-0.5 text-white/20 hover:text-gold-highlight transition-colors">
                                    <i class="fa-star text-[7px]" :class="isFavorite(item.key) ? 'fa-solid text-gold-highlight' : 'fa-regular'"></i>
                                </div>

                                <div class="w-9 h-9 rounded-full flex items-center justify-center transition-all relative"
                                     :class="isPinned(item.key) ? 'bg-accent/25 ring-1 ring-accent/40' : 'bg-white/[0.03]'">
                                    <i class="fa-solid text-[13px]" :class="[item.icon, isPinned(item.key) ? 'text-accent' : 'text-white/60']"></i>
                                </div>
                                <span class="text-[8px] font-bold text-center leading-tight tracking-tight text-white/60 truncate max-w-full mt-1.5"
                                      :class="isPinned(item.key) ? 'text-accent font-black' : ''"
                                      x-text="item.label"></span>

                                <template x-if="editMode">
                                    <div class="absolute inset-0 bg-[#0B0F1A]/70 flex items-center justify-center">
                                        <div class="w-5 h-5 rounded-full flex items-center justify-center text-[8px]"
                                             :class="isPinned(item.key) ? 'bg-accent text-deep-space' : 'bg-white/20 text-white'">
                                            <i class="fa-solid" :class="isPinned(item.key) ? 'fa-check' : 'fa-plus'"></i>
                                        </div>
                                    </div>
                                </template>
                            </button>
                        </template>
                    </div>
                </div>

                {{-- SUPPORT GRID SECTION --}}
                <div id="section-support" class="pt-6 px-3.5">
                    <div class="flex items-center gap-2 mb-3 px-1">
                        <i class="fa-solid fa-headset text-accent text-[10px]"></i>
                        <h3 class="text-[10px] font-black uppercase tracking-wider text-white/80">Support</h3>
                    </div>
                    <div class="grid grid-cols-4 gap-2">
                        <template x-for="item in allItems.filter(i => i.category === 'support')" :key="item.key">
                            <button @click="editMode ? togglePin(item.key, item.label, item.icon, item.color) : selectItem(item)"
                                    class="flex flex-col items-center justify-center p-2 rounded-xl relative overflow-hidden transition-all duration-200 border border-white/[0.03] bg-white/[0.02] hover:bg-white/[0.04] aspect-square active:scale-90 cursor-pointer"
                                    :class="activeTab === item.key ? 'bg-white/10 border-white/10 shadow-[0_0_15px_rgba(0,255,136,0.1)]' : ''">

                                <div x-show="!editMode" @click.stop="toggleFavorite(item.key)" class="absolute top-1 right-1 p-0.5 text-white/20 hover:text-gold-highlight transition-colors">
                                    <i class="fa-star text-[7px]" :class="isFavorite(item.key) ? 'fa-solid text-gold-highlight' : 'fa-regular'"></i>
                                </div>

                                <div class="w-9 h-9 rounded-full flex items-center justify-center transition-all relative"
                                     :class="isPinned(item.key) ? 'bg-accent/25 ring-1 ring-accent/40' : 'bg-white/[0.03]'">
                                    <i class="fa-solid text-[13px]" :class="[item.icon, isPinned(item.key) ? 'text-accent' : 'text-white/60']"></i>

                                    <template x-if="item.live">
                                        <span class="absolute -top-0.5 -right-0.5 flex h-2 w-2">
                                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-premium-red/80 opacity-75"></span>
                                            <span class="relative inline-flex rounded-full h-2 w-2 bg-premium-red"></span>
                                        </span>
                                    </template>
                                </div>
                                <span class="text-[8px] font-bold text-center leading-tight tracking-tight text-white/60 truncate max-w-full mt-1.5"
                                      :class="isPinned(item.key) ? 'text-accent font-black' : ''"
                                      x-text="item.label"></span>

                                <template x-if="editMode">
                                    <div class="absolute inset-0 bg-[#0B0F1A]/70 flex items-center justify-center">
                                        <div class="w-5 h-5 rounded-full flex items-center justify-center text-[8px]"
                                             :class="isPinned(item.key) ? 'bg-accent text-deep-space' : 'bg-white/20 text-white'">
                                            <i class="fa-solid" :class="isPinned(item.key) ? 'fa-check' : 'fa-plus'"></i>
                                        </div>
                                    </div>
                                </template>
                            </button>
                        </template>
                    </div>
                </div>

                {{-- SETTINGS GRID SECTION --}}
                <div id="section-settings" class="pt-6 px-3.5">
                    <div class="flex items-center gap-2 mb-3 px-1">
                        <i class="fa-solid fa-gear text-accent text-[10px]"></i>
                        <h3 class="text-[10px] font-black uppercase tracking-wider text-white/80">Settings</h3>
                    </div>
                    <div class="grid grid-cols-4 gap-2">
                        <template x-for="item in allItems.filter(i => i.category === 'settings')" :key="item.key">
                            <button @click="editMode ? togglePin(item.key, item.label, item.icon, item.color) : selectItem(item)"
                                    class="flex flex-col items-center justify-center p-2 rounded-xl relative overflow-hidden transition-all duration-200 border border-white/[0.03] bg-white/[0.02] hover:bg-white/[0.04] aspect-square active:scale-90 cursor-pointer"
                                    :class="activeTab === item.key ? 'bg-white/10 border-white/10 shadow-[0_0_15px_rgba(0,255,136,0.1)]' : ''">

                                <div x-show="!editMode" @click.stop="toggleFavorite(item.key)" class="absolute top-1 right-1 p-0.5 text-white/20 hover:text-gold-highlight transition-colors">
                                    <i class="fa-star text-[7px]" :class="isFavorite(item.key) ? 'fa-solid text-gold-highlight' : 'fa-regular'"></i>
                                </div>

                                <div class="w-9 h-9 rounded-full flex items-center justify-center transition-all relative"
                                     :class="isPinned(item.key) ? 'bg-accent/25 ring-1 ring-accent/40' : 'bg-white/[0.03]'">
                                    <i class="fa-solid text-[13px]" :class="[item.icon, isPinned(item.key) ? 'text-accent' : 'text-white/60']"></i>
                                </div>
                                <span class="text-[8px] font-bold text-center leading-tight tracking-tight text-white/60 truncate max-w-full mt-1.5"
                                      :class="isPinned(item.key) ? 'text-accent font-black' : ''"
                                      x-text="item.label"></span>

                                <template x-if="editMode">
                                    <div class="absolute inset-0 bg-[#0B0F1A]/70 flex items-center justify-center">
                                        <div class="w-5 h-5 rounded-full flex items-center justify-center text-[8px]"
                                             :class="isPinned(item.key) ? 'bg-accent text-deep-space' : 'bg-white/20 text-white'">
                                            <i class="fa-solid" :class="isPinned(item.key) ? 'fa-check' : 'fa-plus'"></i>
                                        </div>
                                    </div>
                                </template>
                            </button>
                        </template>
                    </div>
                </div>

                @guest
                <div class="mx-3.5 mt-8 mb-4 flex gap-2">
                    <a href="{{ route('login') }}" @click="closeShortcuts()"
                       class="flex-1 py-2.5 rounded-xl bg-white/[0.04] border border-white/[0.08] text-[10px] font-black uppercase text-center text-white active:scale-95 transition-all">Login</a>
                    <a href="{{ route('signup') }}" @click="closeShortcuts()"
                       class="flex-1 py-2.5 rounded-xl text-[10px] font-black uppercase text-center text-white active:scale-95 transition-all" style="background: linear-gradient(135deg, #00FF88 0%, #00D9FF 100%); color: #0B0F1A; font-weight: 900;">Sign Up</a>
                </div>
                @endguest

            </div>
        </div>
    </div>
</div>

<style>
    [x-cloak] { display: none !important; }
    .no-scrollbar::-webkit-scrollbar { display: none !important; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>
