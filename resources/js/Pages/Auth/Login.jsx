import Checkbox from '@/Components/Checkbox';
import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PrimaryButton from '@/Components/PrimaryButton';
import TextInput from '@/Components/TextInput';
import GuestLayout from '@/Layouts/GuestLayout';
import { Head, Link, useForm } from '@inertiajs/react';

export default function Login({ status, canResetPassword }) {
    const { data, setData, post, processing, errors, reset } = useForm({
        email: '',
        password: '',
        remember: false,
    });

    const submit = (e) => {
        e.preventDefault();

        post(route('login'), {
            onFinish: () => reset('password'),
        });
    };

    return (
        <GuestLayout>
            <Head title="Log in - SIMPRO" />

            <div className="min-h-screen bg-slate-50 text-slate-800 flex items-center justify-center p-4 sm:p-6 lg:p-10 selection:bg-amber-500 selection:text-white">
                {/* Container Utama 2 Kolom */}
                <div className="w-full max-w-6xl bg-white border border-slate-200 rounded-2xl shadow-lg shadow-slate-200/70 overflow-hidden grid grid-cols-1 lg:grid-cols-2">
                    
                    {/* CONTAINER KIRI */}
                    <div className="relative bg-gradient-to-br from-amber-50 via-white to-orange-50/70 p-8 sm:p-10 lg:p-12 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-slate-200">
                        <div
                            className="absolute inset-0 opacity-25 pointer-events-none"
                            style={{
                                backgroundImage: `radial-gradient(#d97706 1px, transparent 1px)`,
                                backgroundSize: '24px 24px',
                            }}
                        />

                        <div className="relative z-10">
                            {/* Logo & Brand */}
                            <Link href="/" className="inline-flex items-center gap-3 group">
                                <div className="w-11 h-11 rounded-xl bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center shadow-md shadow-amber-500/20 shrink-0">
                                    <svg className="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path
                                            strokeLinecap="round"
                                            strokeLinejoin="round"
                                            strokeWidth="2.5"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"
                                        />
                                    </svg>
                                </div>
                                <div>
                                    <span className="text-xl font-extrabold tracking-tight text-slate-900 block leading-tight">
                                        SIMPRO<span className="text-amber-600">.</span>
                                    </span>
                                    <span className="text-[11px] text-slate-500 tracking-wider uppercase font-semibold block">
                                        Project Control System
                                    </span>
                                </div>
                            </Link>

                            {/* Konten Informasi */}
                            <div className="mt-8">
                                <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-100 border border-amber-200 text-amber-800 text-xs font-semibold">
                                    <span className="w-2 h-2 rounded-full bg-amber-600 shrink-0" />
                                    <span>Monitoring &amp; Validasi Proyek</span>
                                </div>

                                <h2 className="mt-4 text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight">
                                    Pantau Progres Lapangan dengan Akurat &amp; Terukur
                                </h2>

                                <p className="mt-3 text-sm text-slate-600 leading-relaxed">
                                    Kelola item pekerjaan, tinjau foto bukti progres dari Site Manager, dan validasi laporan secara langsung dalam satu sistem terpadu.
                                </p>
                            </div>

                            {/* Daftar Keunggulan */}
                            <ul className="mt-7 space-y-3 text-sm text-slate-700">
                                <li className="flex items-start gap-3">
                                    <span className="w-5 h-5 mt-0.5 rounded-full bg-amber-500/15 text-amber-700 flex items-center justify-center text-xs font-bold shrink-0">
                                        ✓
                                    </span>
                                    <span>Grafik progres dihitung dari laporan tervalidasi</span>
                                </li>
                                <li className="flex items-start gap-3">
                                    <span className="w-5 h-5 mt-0.5 rounded-full bg-amber-500/15 text-amber-700 flex items-center justify-center text-xs font-bold shrink-0">
                                        ✓
                                    </span>
                                    <span>Dokumentasi foto lapangan &amp; catatan deviasi</span>
                                </li>
                                <li className="flex items-start gap-3">
                                    <span className="w-5 h-5 mt-0.5 rounded-full bg-amber-500/15 text-amber-700 flex items-center justify-center text-xs font-bold shrink-0">
                                        ✓
                                    </span>
                                    <span>Alur persetujuan (Approve / Reject) yang jelas</span>
                                </li>
                            </ul>
                        </div>

                        {/* Footer Container Kiri */}
                        <div className="relative z-10 mt-8 pt-4 border-t border-slate-200 flex items-center justify-between text-xs text-slate-500">
                            <span>&copy; {new Date().getFullYear()} SIMPRO</span>
                            <Link href="/" className="font-semibold text-amber-700 hover:text-amber-800 hover:underline">
                                &larr; Kembali ke Beranda
                            </Link>
                        </div>
                    </div>

                    {/* CONTAINER KANAN: FORM LOGIN */}
                    <div className="bg-white p-8 sm:p-10 lg:p-12 flex flex-col justify-center">
                        <div className="w-full max-w-md mx-auto">
                            <div className="mb-6">
                                <h1 className="text-2xl font-bold text-slate-900">
                                    Masuk ke Akun Anda
                                </h1>
                                <p className="text-sm text-slate-500 mt-1">
                                    Silakan masukkan email dan password untuk melanjutkan.
                                </p>
                            </div>

                            {status && (
                                <div className="mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-sm font-medium text-emerald-700">
                                    {status}
                                </div>
                            )}

                            <form onSubmit={submit} className="space-y-4">
                                <div>
                                    <InputLabel
                                        htmlFor="email"
                                        value="Email"
                                        className="text-slate-700 font-semibold text-sm"
                                    />

                                    <TextInput
                                        id="email"
                                        type="email"
                                        name="email"
                                        value={data.email}
                                        placeholder="nama@perusahaan.com"
                                        className="mt-1.5 block w-full rounded-xl border-slate-300 bg-white text-slate-900 placeholder-slate-400 shadow-sm focus:border-amber-500 focus:ring-amber-500"
                                        autoComplete="username"
                                        isFocused={true}
                                        onChange={(e) => setData('email', e.target.value)}
                                    />

                                    <InputError message={errors.email} className="mt-2" />
                                </div>

                                <div>
                                    <InputLabel
                                        htmlFor="password"
                                        value="Password"
                                        className="text-slate-700 font-semibold text-sm"
                                    />

                                    <TextInput
                                        id="password"
                                        type="password"
                                        name="password"
                                        value={data.password}
                                        placeholder="••••••••"
                                        className="mt-1.5 block w-full rounded-xl border-slate-300 bg-white text-slate-900 placeholder-slate-400 shadow-sm focus:border-amber-500 focus:ring-amber-500"
                                        autoComplete="current-password"
                                        onChange={(e) => setData('password', e.target.value)}
                                    />

                                    <InputError message={errors.password} className="mt-2" />
                                </div>

                                {/* <div className="flex items-center justify-between gap-2 pt-1">
                                    <label className="flex items-center cursor-pointer">
                                        <Checkbox
                                            name="remember"
                                            checked={data.remember}
                                            className="rounded border-slate-300 text-amber-600 shadow-sm focus:ring-amber-500"
                                            onChange={(e) =>
                                                setData('remember', e.target.checked)
                                            }
                                        />
                                        <span className="ms-2 text-sm text-slate-600">
                                            Remember me
                                        </span>
                                    </label>

                                    {canResetPassword && (
                                        <Link
                                            href={route('password.request')}
                                            className="rounded-md text-xs sm:text-sm font-medium text-amber-700 hover:text-amber-800 hover:underline focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2"
                                        >
                                            Forgot your password?
                                        </Link>
                                    )}
                                </div> */}

                                <div className="pt-3">
                                    <PrimaryButton
                                        className="w-full justify-center py-3 px-4 rounded-xl bg-amber-500 hover:bg-amber-600 active:bg-amber-700 text-white font-bold text-sm tracking-wide shadow-md shadow-amber-500/25 focus:ring-amber-500 transition"
                                        disabled={processing}
                                    >
                                        {processing ? 'Memproses...' : 'Log in'}
                                    </PrimaryButton>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </GuestLayout>
    );
}