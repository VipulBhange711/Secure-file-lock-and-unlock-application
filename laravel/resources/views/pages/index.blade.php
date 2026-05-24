@extends('layouts.marketing')

@section('title', 'Secure File Lock and Unlock')

@section('main')
        <!-- Hero Section -->
        <section class="relative py-24 text-white overflow-hidden">
            <!-- Hero Background Image -->
            <div class="absolute inset-0 z-0">
                <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=1920&q=80" alt="Security Background" class="w-full h-full object-cover brightness-[0.3]">
                <div class="absolute inset-0 bg-gradient-to-r from-indigo-900/90 to-blue-900/80"></div>
            </div>

            <div class="container mx-auto px-6 text-center relative z-10">
                <h1 class="text-5xl font-extrabold md:text-7xl mb-6 animate-fade-in-down tracking-tight">
                    Secure Your Files <br><span class="text-indigo-400">With Confidence</span>
                </h1>
                <p class="text-xl md:text-2xl mb-10 text-indigo-100 max-w-3xl mx-auto font-medium">
                    The ultimate professional-grade solution for encrypting, storing, and managing your most sensitive data with bank-level security protocols.
                </p>
                <div class="flex flex-col md:flex-row justify-center space-y-4 md:space-y-0 md:space-x-6">
                    <a href="register.html" class="bg-indigo-600 text-white px-10 py-4 rounded-2xl font-bold text-lg hover:bg-indigo-500 hover:shadow-2xl hover:shadow-indigo-500/40 hover:-translate-y-1 transition-all duration-300">
                        Get Started Free
                    </a>
                    <a href="features.html" class="bg-white/10 backdrop-blur-md border border-white/20 text-white px-10 py-4 rounded-2xl font-bold text-lg hover:bg-white hover:text-indigo-600 transition-all duration-300">
                        Explore Features
                    </a>
                </div>
            </div>
        </section>

        <!-- Features Summary Section -->
        <section class="py-24 bg-white">
            <div class="container mx-auto px-6">
                <div class="text-center mb-20">
                    <h2 class="text-4xl font-bold text-slate-900 mb-4">Uncompromising Security</h2>
                    <p class="text-slate-500 max-w-2xl mx-auto text-lg">We use the same encryption standards as leading financial institutions to ensure your data remains your data.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                    <div class="bg-slate-50 p-10 rounded-3xl border border-slate-100 hover:shadow-2xl hover:shadow-indigo-500/10 hover:-translate-y-2 transition-all duration-300 group">
                        <div class="w-16 h-16 bg-indigo-600 text-white rounded-2xl flex items-center justify-center text-2xl mb-8 shadow-lg shadow-indigo-200">
                            <i class="fas fa-lock"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900 mb-4">AES-256 Encryption</h3>
                        <p class="text-slate-600 leading-relaxed">Your files are encrypted using military-grade AES-256 algorithms. Data is unreadable without your unique private key.</p>
                    </div>
                    <div class="bg-slate-50 p-10 rounded-3xl border border-slate-100 hover:shadow-2xl hover:shadow-blue-500/10 hover:-translate-y-2 transition-all duration-300 group">
                        <div class="w-16 h-16 bg-blue-600 text-white rounded-2xl flex items-center justify-center text-2xl mb-8 shadow-lg shadow-blue-200">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900 mb-4">Live Monitoring</h3>
                        <p class="text-slate-600 leading-relaxed">Track all file interactions with our live analytics dashboard. Stay informed about every lock and unlock attempt instantly.</p>
                    </div>
                    <div class="bg-slate-50 p-10 rounded-3xl border border-slate-100 hover:shadow-2xl hover:shadow-purple-500/10 hover:-translate-y-2 transition-all duration-300 group">
                        <div class="w-16 h-16 bg-purple-600 text-white rounded-2xl flex items-center justify-center text-2xl mb-8 shadow-lg shadow-purple-200">
                            <i class="fas fa-cloud-shield"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900 mb-4">Vault Storage</h3>
                        <p class="text-slate-600 leading-relaxed">Redundant, encrypted storage ensures your files are safe from hardware failure and always available in your secure vault.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Visual Highlight Section -->
        <section class="py-24 bg-slate-900 text-white overflow-hidden">
            <div class="container mx-auto px-6">
                <div class="flex flex-col md:flex-row items-center gap-16">
                    <div class="md:w-1/2">
                        <span class="text-indigo-400 font-bold tracking-widest text-sm uppercase mb-4 block">Advanced Dashboard</span>
                        <h2 class="text-4xl md:text-5xl font-bold mb-6 leading-tight">Total Control Over <br>Your Data Access</h2>
                        <p class="text-slate-400 text-lg mb-8 leading-relaxed">Our modern dashboard provides a bird's-eye view of your entire security ecosystem. Manage users, monitor logs, and secure files with just a few clicks.</p>
                        <ul class="space-y-4 mb-10">
                            <li class="flex items-center space-x-3 text-slate-300">
                                <i class="fas fa-check-circle text-indigo-500"></i>
                                <span>Role-based access control (RBAC)</span>
                            </li>
                            <li class="flex items-center space-x-3 text-slate-300">
                                <i class="fas fa-check-circle text-indigo-500"></i>
                                <span>Real-time encryption status tracking</span>
                            </li>
                            <li class="flex items-center space-x-3 text-slate-300">
                                <i class="fas fa-check-circle text-indigo-500"></i>
                                <span>Comprehensive audit logs for compliance</span>
                            </li>
                        </ul>
                        <a href="dashboard.html" class="text-white font-bold hover:text-indigo-400 transition-colors flex items-center group">
                            Explore the Dashboard <i class="fas fa-arrow-right ml-3 group-hover:translate-x-2 transition-transform"></i>
                        </a>
                    </div>
                    <div class="md:w-1/2 relative">
                        <div class="relative z-10 bg-slate-800 p-4 rounded-3xl border border-slate-700 shadow-2xl shadow-indigo-500/20">
                            <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800&q=80" alt="Dashboard Preview" class="rounded-2xl w-full h-auto">
                        </div>
                        <div class="absolute -right-20 -bottom-20 w-64 h-64 bg-indigo-600 rounded-full blur-3xl opacity-20"></div>
                        <div class="absolute -left-20 -top-20 w-64 h-64 bg-blue-600 rounded-full blur-3xl opacity-20"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats Section -->
        <section class="py-24 bg-white">
            <div class="container mx-auto px-6">
                <div class="bg-gradient-to-br from-indigo-600 to-indigo-800 rounded-[3rem] p-12 md:p-20 shadow-2xl relative overflow-hidden">
                    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-white/10 rounded-full blur-3xl"></div>
                    
                    <div class="relative z-10 grid grid-cols-2 md:grid-cols-4 gap-12 text-center text-white">
                        <div>
                            <div class="text-5xl font-extrabold mb-3">10M+</div>
                            <div class="text-indigo-200 uppercase tracking-widest text-[10px] font-bold">Files Secured</div>
                        </div>
                        <div>
                            <div class="text-5xl font-extrabold mb-3">500K+</div>
                            <div class="text-indigo-200 uppercase tracking-widest text-[10px] font-bold">Global Users</div>
                        </div>
                        <div>
                            <div class="text-5xl font-extrabold mb-3">99.9%</div>
                            <div class="text-indigo-200 uppercase tracking-widest text-[10px] font-bold">Uptime</div>
                        </div>
                        <div>
                            <div class="text-5xl font-extrabold mb-3">24/7</div>
                            <div class="text-indigo-200 uppercase tracking-widest text-[10px] font-bold">Support</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-24 bg-slate-50 relative overflow-hidden">
            <div class="container mx-auto px-6 text-center relative z-10">
                <h2 class="text-4xl md:text-5xl font-bold text-slate-900 mb-6">Ready to secure your digital life?</h2>
                <p class="text-xl text-slate-500 mb-12 max-w-2xl mx-auto leading-relaxed">Join thousands of satisfied users who trust SecureFile for their data protection needs. Start your free trial today.</p>
                <div class="flex flex-col md:flex-row justify-center items-center space-y-4 md:space-y-0 md:space-x-6">
                    <a href="register.html" class="bg-indigo-600 text-white px-12 py-5 rounded-2xl font-bold text-xl hover:bg-indigo-700 hover:shadow-2xl hover:shadow-indigo-500/30 transition-all active:scale-95 w-full md:w-auto">
                        Create Your Account
                    </a>
                    <a href="contact.html" class="text-slate-600 font-bold hover:text-indigo-600 transition-colors">
                        Contact Sales Team
                    </a>
                </div>
            </div>
            <!-- Decorative Elements -->
            <div class="absolute left-0 bottom-0 w-64 h-64 bg-indigo-100 rounded-full blur-3xl opacity-50 -ml-32 -mb-32"></div>
        </section>
@endsection
