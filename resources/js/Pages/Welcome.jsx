import React, { useState, useEffect } from 'react';
import { Head, Link } from '@inertiajs/react';

export default function Welcome({ auth }) {
    const [scrollY, setScrollY] = useState(0);

    // Efek Parallax ringan saat halaman di-scroll
    useEffect(() => {
        const handleScroll = () => {
            setScrollY(window.scrollY);
        };
        window.addEventListener('scroll', handleScroll, { passive: true });
        return () => window.removeEventListener('scroll', handleScroll);
    }, []);

    return (
        <>
            <Head title="Sistem Monitoring & Validasi Proyek" />

            <div className="min-h-screen bg-slate-50 text-slate-800 font-sans selection:bg-amber-500 selection:text-white overflow-x-hidden">
                
                {/* Navbar Terang / Glassmorphism */}
                <header className="fixed top-0 left-0 right-0 z-50 transition-all duration-300 bg-white/85 backdrop-blur-md border-b border-slate-200/80 shadow-sm">
                    <div className="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
                        {/* Brand / Logo */}
                        <div className="flex items-center gap-3">
                            <div className="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center shadow-md shadow-amber-500/20">
                                <svg className="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                            <div>
                                <span className="text-lg font-bold tracking-tight text-slate-900 block leading-none">
                                    SIMPRO<span className="text-amber-600">.</span>
                                </span>
                                <span className="text-[11px] text-slate-500 tracking-wider uppercase font-medium">
                                    Project Control System
                                </span>
                            </div>
                        </div>

                        {/* Navigation Links */}
                        <nav className="flex items-center gap-4">
                            <a href="#fitur" className="hidden md:inline-block text-sm font-medium text-slate-600 hover:text-amber-600 transition">
                                Fitur Utama
                            </a>
                            <a href="#alur" className="hidden md:inline-block text-sm font-medium text-slate-600 hover:text-amber-600 transition mr-2">
                                Alur Kerja
                            </a>

                            {auth.user ? (
                                <Link
                                    href={route('dashboard')}
                                    className="px-5 py-2.5 rounded-lg bg-amber-500 hover:bg-amber-600 text-white font-semibold text-sm transition shadow-md shadow-amber-500/25"
                                >
                                    Masuk ke Dashboard
                                </Link>
                            ) : (
                                <Link
                                    href={route('login')}
                                    className="px-5 py-2.5 rounded-lg bg-amber-500 hover:bg-amber-600 text-white font-semibold text-sm transition shadow-md shadow-amber-500/25 flex items-center gap-2"
                                >
                                    <span>Log in</span>
                                    <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </Link>
                            )}
                        </nav>
                    </div>
                </header>

                {/* HERO SECTION DENGAN PARALLAX (TEMA TERANG) */}
                <section className="relative min-h-screen flex items-center justify-center pt-20 overflow-hidden">
                    {/* Layer 1: Background Image dengan efek Parallax */}
                    <div
                        className="absolute inset-0 z-0 bg-cover bg-center bg-no-repeat scale-110 opacity-35"
                        style={{
                            backgroundImage: `url('https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1920&q=80')`,
                            transform: `translateY(${scrollY * 0.4}px)`,
                        }}
                    />

                    {/* Layer 2: Gradient Overlay Terang agar teks sangat kontras & bersih */}
                    <div className="absolute inset-0 z-10 bg-gradient-to-b from-white/90 via-slate-50/85 to-slate-50" />

                    {/* Layer 3: Dot Pattern Dekoratif */}
                    <div
                        className="absolute inset-0 z-10 opacity-30"
                        style={{
                            backgroundImage: `radial-gradient(#d97706 1px, transparent 1px)`,
                            backgroundSize: '32px 32px',
                            transform: `translateY(${scrollY * 0.15}px)`,
                        }}
                    />

                    {/* Konten Utama Hero */}
                    <div
                        className="relative z-20 max-w-5xl mx-auto px-6 text-center"
                        style={{
                            transform: `translateY(${scrollY * -0.1}px)`,
                            opacity: Math.max(1 - scrollY / 700, 0),
                        }}
                    >
                        <div className="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-100 border border-amber-300 text-amber-800 text-xs font-semibold mb-6 shadow-sm">
                            <span className="w-2 h-2 rounded-full bg-amber-600 animate-pulse" />
                            Sistem Monitoring Progres Lapangan Real-Time
                        </div>

                        <h1 className="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-slate-900 leading-tight">
                            Kendali Penuh & Transparansi <br className="hidden sm:block" />
                            <span className="text-transparent bg-clip-text bg-gradient-to-r from-amber-600 to-orange-600">
                                Progres Proyek Konstruksi
                            </span>
                        </h1>

                        <p className="mt-6 text-base sm:text-lg text-slate-600 max-w-2xl mx-auto leading-relaxed">
                            Pantau capaian setiap item pekerjaan, tinjau bukti foto lapangan dari Site Manager, dan lakukan validasi laporan secara akurat dalam satu dashboard terintegrasi.
                        </p>

                        <div className="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
                            {auth.user ? (
                                <Link
                                    href={route('dashboard')}
                                    className="w-full sm:w-auto px-8 py-3.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-base transition shadow-lg shadow-amber-500/25"
                                >
                                    Buka Dashboard Utama
                                </Link>
                            ) : (
                                <Link
                                    href={route('login')}
                                    className="w-full sm:w-auto px-8 py-3.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-base transition shadow-lg shadow-amber-500/25"
                                >
                                    Mulai Sekarang
                                </Link>
                            )}
                            <a
                                href="#fitur"
                                className="w-full sm:w-auto px-8 py-3.5 rounded-xl bg-white hover:bg-slate-100 text-slate-800 font-semibold text-base border border-slate-300 shadow-sm transition"
                            >
                                Pelajari Fitur
                            </a>
                        </div>

                        {/* Indikator Scroll */}
                        <div className="mt-16 flex justify-center animate-bounce">
                            <a href="#fitur" aria-label="Scroll ke bawah" className="text-slate-400 hover:text-amber-600 transition">
                                <svg className="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </section>

                {/* SECTION FITUR UTAMA */}
                <section id="fitur" className="relative z-20 py-24 bg-slate-50 px-6">
                    <div className="max-w-7xl mx-auto">
                        <div className="text-center max-w-2xl mx-auto mb-16">
                            <h2 className="text-3xl sm:text-4xl font-bold text-slate-900">
                                Dirancang untuk Akurasi Pelaporan
                            </h2>
                            <p className="mt-4 text-slate-600">
                                Menghubungkan pelaporan lapangan oleh Site Manager dengan pengawasan eksekutif oleh Pimpinan secara cepat dan terukur.
                            </p>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
                            {/* Card 1 */}
                            <div className="p-8 rounded-2xl bg-white border border-slate-200/90 shadow-sm hover:shadow-md hover:border-amber-400 transition group">
                                <div className="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center mb-6 group-hover:scale-110 transition">
                                    <svg className="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                    </svg>
                                </div>
                                <h3 className="text-xl font-bold text-slate-900 mb-3">Visualisasi Grafik Valid</h3>
                                <p className="text-slate-600 text-sm leading-relaxed">
                                    Grafik persentase proyek dihitung secara otomatis hanya berdasarkan laporan yang telah disetujui oleh Pimpinan.
                                </p>
                            </div>

                            {/* Card 2 */}
                            <div className="p-8 rounded-2xl bg-white border border-slate-200/90 shadow-sm hover:shadow-md hover:border-amber-400 transition group">
                                <div className="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 border border-amber-100 flex items-center justify-center mb-6 group-hover:scale-110 transition">
                                    <svg className="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <h3 className="text-xl font-bold text-slate-900 mb-3">Bukti Foto Lapangan</h3>
                                <p className="text-slate-600 text-sm leading-relaxed">
                                    Setiap laporan progres dilengkapi dokumentasi foto lapangan dan catatan deviasi untuk memastikan kesesuaian fisik pekerjaan.
                                </p>
                            </div>

                            {/* Card 3 */}
                            <div className="p-8 rounded-2xl bg-white border border-slate-200/90 shadow-sm hover:shadow-md hover:border-amber-400 transition group">
                                <div className="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center mb-6 group-hover:scale-110 transition">
                                    <svg className="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <h3 className="text-xl font-bold text-slate-900 mb-3">Validasi Berlapis</h3>
                                <p className="text-slate-600 text-sm leading-relaxed">
                                    Alur persetujuan (Approve / Reject) yang jelas memudahkan Pimpinan mengembalikan laporan apabila diperlukan revisi.
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                {/* SECTION PARALLAX BANNER KEDUA (TEMA TERANG) */}
                <section
                    id="alur"
                    className="relative py-28 bg-fixed bg-cover bg-center border-y border-slate-200"
                    style={{
                        backgroundImage: `url('https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1920&q=80')`,
                    }}
                >
                    <div className="absolute inset-0 bg-white/90 backdrop-blur-[2px]" />

                    <div className="relative z-10 max-w-5xl mx-auto px-6 text-center">
                        <h2 className="text-3xl sm:text-4xl font-bold text-slate-900">
                            Alur Pelaporan yang Terstruktur
                        </h2>
                        <p className="mt-4 text-slate-600 max-w-xl mx-auto">
                            Mulai dari input progres item pekerjaan di lapangan hingga pembaruan grafik eksekutif secara otomatis.
                        </p>

                        <div className="mt-12 grid grid-cols-1 sm:grid-cols-3 gap-6 text-left">
                            <div className="p-6 rounded-xl bg-white/95 shadow-sm border border-slate-200">
                                <span className="text-amber-600 font-extrabold text-2xl">01</span>
                                <h4 className="text-lg font-bold text-slate-900 mt-2">Input Site Manager</h4>
                                <p className="text-slate-600 text-sm mt-1 leading-relaxed">
                                    Site Manager mengunggah persentase progres, catatan deviasi, dan foto bukti item pekerjaan.
                                </p>
                            </div>
                            <div className="p-6 rounded-xl bg-white/95 shadow-sm border border-slate-200">
                                <span className="text-amber-600 font-extrabold text-2xl">02</span>
                                <h4 className="text-lg font-bold text-slate-900 mt-2">Tinjauan Pimpinan</h4>
                                <p className="text-slate-600 text-sm mt-1 leading-relaxed">
                                    Pimpinan memeriksa detail laporan dan bukti visual untuk menyetujui atau menolak laporan.
                                </p>
                            </div>
                            <div className="p-6 rounded-xl bg-white/95 shadow-sm border border-slate-200">
                                <span className="text-amber-600 font-extrabold text-2xl">03</span>
                                <h4 className="text-lg font-bold text-slate-900 mt-2">Kalkulasi Real-Time</h4>
                                <p className="text-slate-600 text-sm mt-1 leading-relaxed">
                                    Laporan berstatus disetujui langsung memperbarui rata-rata progres dan grafik utama proyek.
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                {/* FOOTER TERANG */}
                <footer className="bg-white py-10 px-6 text-center text-sm text-slate-500">
                    <p>
                        &copy; {new Date().getFullYear()} Sistem Monitoring & Validasi Proyek. All rights reserved.
                    </p>
                </footer>
            </div>
        </>
    );
}