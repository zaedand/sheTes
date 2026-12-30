import { router } from '@inertiajs/vue3';
import { toast } from 'vue-sonner';
import type { FlashToast } from '@/types/ui';

let lastToastKey = '';
let lastToastAt = 0;

function showToastOnce(type: FlashToast['type'], message: string): void {
    const now = Date.now();
    const key = `${type}:${message}`;

    if (key === lastToastKey && now - lastToastAt < 400) {
        return;
    }

    lastToastKey = key;
    lastToastAt = now;
    toast[type](message);
}

function getHttpErrorMessage(status: number): string {
    switch (status) {
        case 401:
            return 'Sesi login Anda tidak valid atau sudah berakhir. Silakan masuk kembali.';
        case 403:
            return 'Anda tidak memiliki izin untuk melakukan tindakan ini.';
        case 404:
            return 'Data atau halaman yang dicari tidak ditemukan.';
        case 419:
            return 'Sesi halaman telah berakhir. Silakan muat ulang dan coba lagi.';
        case 422:
            return 'Data yang dikirim tidak valid. Periksa kembali isian Anda.';
        case 429:
            return 'Terlalu banyak percobaan. Silakan tunggu beberapa saat lalu coba lagi.';
        default:
            return status >= 500
                ? 'Terjadi kesalahan pada server. Silakan coba beberapa saat lagi.'
                : 'Permintaan tidak dapat diproses. Silakan coba lagi.';
    }
}

export function initializeFlashToast(): void {
    router.on('flash', (event) => {
        const flash = (event as CustomEvent).detail?.flash;
        const data = flash?.toast as FlashToast | undefined;

        if (!data?.message) {
            return;
        }

        showToastOnce(data.type, data.message);
    });

    router.on('httpException', (event) => {
        const status = (event as CustomEvent).detail?.response?.status;
        if (typeof status === 'number') {
            showToastOnce('error', getHttpErrorMessage(status));
        }
    });

    router.on('networkError', () => {
        showToastOnce(
            'error',
            'Gagal terhubung ke server. Periksa koneksi internet Anda lalu coba lagi.',
        );
    });
}
