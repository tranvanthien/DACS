// Sticker Storage using IndexedDB (supports large files)
// IndexedDB can store hundreds of MB, unlike localStorage (5-10MB limit)

const DB_NAME = 'AnimationStickerDB';
const DB_VERSION = 1;
const STORE_NAME = 'stickers';

let db = null;

// Initialize IndexedDB
function initStickerDB() {
    return new Promise((resolve, reject) => {
        console.log('🗄️ Initializing IndexedDB for stickers...');

        const request = indexedDB.open(DB_NAME, DB_VERSION);

        request.onerror = () => {
            console.error('❌ IndexedDB error:', request.error);
            reject(request.error);
        };

        request.onsuccess = () => {
            db = request.result;
            console.log('✅ IndexedDB initialized successfully');
            resolve(db);
        };

        request.onupgradeneeded = (event) => {
            console.log('🔧 Creating IndexedDB structure...');
            const db = event.target.result;

            // Create object store if it doesn't exist
            if (!db.objectStoreNames.contains(STORE_NAME)) {
                const objectStore = db.createObjectStore(STORE_NAME, { keyPath: 'id', autoIncrement: true });
                objectStore.createIndex('name', 'name', { unique: false });
                objectStore.createIndex('timestamp', 'timestamp', { unique: false });
                console.log('✅ Object store created');
            }
        };
    });
}

// Save sticker to IndexedDB
function saveStickerToDB(sticker) {
    return new Promise((resolve, reject) => {
        if (!db) {
            reject(new Error('Database not initialized'));
            return;
        }

        const transaction = db.transaction([STORE_NAME], 'readwrite');
        const objectStore = transaction.objectStore(STORE_NAME);

        // Add timestamp
        sticker.timestamp = Date.now();

        const request = objectStore.add(sticker);

        request.onsuccess = () => {
            console.log(`✅ Saved sticker to IndexedDB: ${sticker.name} (ID: ${request.result})`);
            resolve(request.result);
        };

        request.onerror = () => {
            console.error('❌ Error saving sticker:', request.error);
            reject(request.error);
        };
    });
}

// Get all stickers from IndexedDB
function getAllStickersFromDB() {
    return new Promise((resolve, reject) => {
        if (!db) {
            reject(new Error('Database not initialized'));
            return;
        }

        const transaction = db.transaction([STORE_NAME], 'readonly');
        const objectStore = transaction.objectStore(STORE_NAME);
        const request = objectStore.getAll();

        request.onsuccess = () => {
            console.log(`📦 Loaded ${request.result.length} stickers from IndexedDB`);
            resolve(request.result);
        };

        request.onerror = () => {
            console.error('❌ Error loading stickers:', request.error);
            reject(request.error);
        };
    });
}

// Delete sticker from IndexedDB
function deleteStickerFromDB(id) {
    return new Promise((resolve, reject) => {
        if (!db) {
            reject(new Error('Database not initialized'));
            return;
        }

        const transaction = db.transaction([STORE_NAME], 'readwrite');
        const objectStore = transaction.objectStore(STORE_NAME);
        const request = objectStore.delete(id);

        request.onsuccess = () => {
            console.log(`🗑️ Deleted sticker ID: ${id}`);
            resolve();
        };

        request.onerror = () => {
            console.error('❌ Error deleting sticker:', request.error);
            reject(request.error);
        };
    });
}

// Clear all stickers from IndexedDB
function clearAllStickersFromDB() {
    return new Promise((resolve, reject) => {
        if (!db) {
            reject(new Error('Database not initialized'));
            return;
        }

        const transaction = db.transaction([STORE_NAME], 'readwrite');
        const objectStore = transaction.objectStore(STORE_NAME);
        const request = objectStore.clear();

        request.onsuccess = () => {
            console.log('🗑️ All stickers cleared from IndexedDB');
            resolve();
        };

        request.onerror = () => {
            console.error('❌ Error clearing stickers:', request.error);
            reject(request.error);
        };
    });
}

// Get database size estimate
function getDBSize() {
    if (navigator.storage && navigator.storage.estimate) {
        return navigator.storage.estimate().then(estimate => {
            const usedMB = (estimate.usage / 1024 / 1024).toFixed(2);
            const quotaMB = (estimate.quota / 1024 / 1024).toFixed(2);
            console.log(`💾 Storage: ${usedMB} MB / ${quotaMB} MB used`);
            return { used: usedMB, quota: quotaMB, percentage: (estimate.usage / estimate.quota * 100).toFixed(2) };
        });
    }
    return Promise.resolve(null);
}

// Migrate from localStorage to IndexedDB (one-time migration)
async function migrateFromLocalStorage() {
    try {
        const oldData = localStorage.getItem('stickerList');
        if (oldData) {
            console.log('🔄 Migrating stickers from localStorage to IndexedDB...');
            const stickers = JSON.parse(oldData);

            for (const sticker of stickers) {
                await saveStickerToDB(sticker);
            }

            console.log(`✅ Migrated ${stickers.length} stickers to IndexedDB`);

            // Clear localStorage after successful migration
            localStorage.removeItem('stickerList');
            console.log('🗑️ Cleared old localStorage data');
        }
    } catch (e) {
        console.error('❌ Migration error:', e);
    }
}

// Initialize on load
console.log('🚀 Sticker Storage (IndexedDB) module loaded');
