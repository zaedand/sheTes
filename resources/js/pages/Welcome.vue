<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { BookOpen, ExternalLink, Moon, PlayCircle, Sun } from '@lucide/vue';
import { computed } from 'vue';
import AppLogo from '@/components/AppLogo.vue';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { Button } from '@/components/ui/button';
import { useAppearance } from '@/composables/useAppearance';
import { dashboard, home, login, register } from '@/routes';

const page = usePage();
const appName = computed(() => page.props.name || 'Anzen Information System');
const user = computed(() => page.props.auth.user);
const { resolvedAppearance, updateAppearance } = useAppearance();
const isDark = computed(() => resolvedAppearance.value === 'dark');

const toggleTheme = () => {
    updateAppearance(isDark.value ? 'light' : 'dark');
};

const resources = [
    {
        title: 'Dokumentasi Laravel',
        description:
            'Panduan routing, keamanan, autentikasi, dan referensi API.',
        href: 'https://laravel.com/docs',
        icon: BookOpen,
    },
    {
        title: 'Laracasts',
        description: 'Video tutorial Laravel, Inertia.js, dan Vue 3.',
        href: 'https://laracasts.com',
        icon: PlayCircle,
    },
];
</script>

<template>
    <Head title="Beranda" />

    <div
        class="flex min-h-svh flex-col bg-gray-50 text-gray-800 dark:bg-gray-950 dark:text-white/90"
    >
        <!-- Header bergaya TailAdmin -->
        <header
            class="sticky top-0 z-30 border-b border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900"
        >
            <div
                class="mx-auto flex h-18 w-full max-w-6xl items-center justify-between gap-3 px-4 sm:px-6"
            >
                <Link
                    :href="user ? dashboard() : home()"
                    class="flex items-center gap-3 rounded-lg focus-visible:ring-3 focus-visible:ring-brand-500/25 focus-visible:outline-none"
                >
                    <AppLogo />
                </Link>

                <nav
                    class="flex items-center gap-2 sm:gap-3"
                    aria-label="Navigasi utama"
                >
                    <Button
                        variant="outline"
                        size="icon"
                        class="size-11 rounded-full border-gray-200 text-gray-600 md:size-10 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300"
                        :aria-label="
                            isDark
                                ? 'Ganti ke mode terang'
                                : 'Ganti ke mode gelap'
                        "
                        @click="toggleTheme"
                    >
                        <Sun v-if="isDark" class="size-5" aria-hidden="true" />
                        <Moon v-else class="size-5" aria-hidden="true" />
                    </Button>

                    <Button v-if="user" as-child>
                        <Link :href="dashboard()">Buka dasbor</Link>
                    </Button>
                    <template v-else>
                        <Button as-child variant="outline">
                            <Link :href="login()">Masuk</Link>
                        </Button>
                        <Button as-child>
                            <Link :href="register()">Daftar</Link>
                        </Button>
                    </template>
                </nav>
            </div>
        </header>

        <!-- Konten utama -->
        <main
            class="mx-auto flex w-full max-w-6xl flex-1 items-center px-4 py-10 sm:px-6 lg:py-16"
        >
            <div
                class="grid w-full grid-cols-1 overflow-hidden rounded-2xl border border-gray-200 bg-white lg:grid-cols-12 dark:border-gray-800 dark:bg-white/[0.03]"
            >
                <div
                    class="flex flex-col justify-center p-7 sm:p-12 lg:col-span-7"
                >
                    <h1
                        class="text-3xl font-semibold tracking-tight text-gray-800 sm:text-4xl dark:text-white/90"
                    >
                        {{ appName }}
                    </h1>
                    <p
                        class="mt-3 max-w-lg text-base leading-relaxed text-gray-500 dark:text-gray-400"
                    >
                        Platform digitalisasi proses keselamatan kerja
                        Departemen SHE, PT Fuji Seat Indonesia, Plant Suryacipta
                        2.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <Button v-if="user" as-child size="lg">
                            <Link :href="dashboard()">Buka dasbor</Link>
                        </Button>
                        <template v-else>
                            <Button as-child size="lg">
                                <Link :href="login()">Masuk ke akun</Link>
                            </Button>
                            <Button as-child variant="outline" size="lg">
                                <Link :href="register()">Buat akun</Link>
                            </Button>
                        </template>
                    </div>

                    <div
                        class="mt-10 grid grid-cols-1 gap-4 border-t border-gray-100 pt-8 sm:grid-cols-2 dark:border-gray-800"
                    >
                        <a
                            v-for="resource in resources"
                            :key="resource.title"
                            :href="resource.href"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="group flex items-start gap-3 rounded-xl border border-gray-200 p-4 transition-colors hover:border-brand-300 hover:bg-brand-25 dark:border-gray-800 dark:hover:border-brand-500/40 dark:hover:bg-brand-500/5"
                        >
                            <component
                                :is="resource.icon"
                                class="mt-0.5 size-5 shrink-0 text-brand-600 dark:text-brand-400"
                                aria-hidden="true"
                            />
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-1.5">
                                    <span
                                        class="text-sm font-medium text-gray-800 dark:text-white/90"
                                    >
                                        {{ resource.title }}
                                    </span>
                                    <ExternalLink
                                        class="size-3.5 text-gray-400 dark:text-gray-500"
                                        aria-hidden="true"
                                    />
                                </div>
                                <p
                                    class="mt-1 text-xs leading-relaxed text-gray-500 dark:text-gray-400"
                                >
                                    {{ resource.description }}
                                </p>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Panel brand kanan bergaya TailAdmin -->
                <div
                    class="flex flex-col items-center justify-center bg-brand-950 p-10 text-center lg:col-span-5 dark:border-t dark:border-gray-800 dark:bg-gray-900 lg:dark:border-t-0 lg:dark:border-l"
                >
                    <div
                        class="mb-5 flex size-14 items-center justify-center rounded-2xl bg-brand-500 text-white shadow-theme-md"
                    >
                        <AppLogoIcon
                            class="size-8 fill-current"
                            aria-hidden="true"
                        />
                    </div>
                    <p class="text-xl font-semibold tracking-tight text-white">
                        {{ appName }}
                    </p>
                    <p
                        class="mt-2 max-w-xs text-sm leading-relaxed text-brand-100/80 dark:text-gray-400"
                    >
                        IBPR, Temuan SHE/KY, Pelatihan KYT, dan Peralatan
                        Pemadam Kebakaran.
                    </p>
                </div>
            </div>
        </main>

        <footer
            class="border-t border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900"
        >
            <div
                class="mx-auto flex w-full max-w-6xl items-center justify-between px-4 py-5 text-xs text-gray-500 sm:px-6 dark:text-gray-400"
            >
                <span>{{ appName }}</span>
                <a
                    href="https://laravel.com/docs/starter-kits#vue"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="hover:text-gray-900 hover:underline dark:hover:text-white"
                >
                    Dokumentasi starter kit
                </a>
            </div>
        </footer>
    </div>
</template>
