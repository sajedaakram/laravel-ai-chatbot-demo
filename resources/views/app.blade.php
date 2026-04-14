<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <title>LaraChatPilot — Smart AI Chatbot for Any Business</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 antialiased">

    {{-- Navbar --}}
    <nav class="bg-white border-b border-gray-200">
        <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="/" class="flex items-center gap-2.5">
                <div class="w-9 h-9 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-xl flex items-center justify-center shadow-sm">
                    <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                </div>
                <div>
                    <span class="font-bold text-lg text-gray-900">Lara<span class="text-indigo-600">Chat</span>Pilot</span>
                </div>
            </a>
            <div class="flex items-center gap-6">
                <a href="#features" class="text-sm text-gray-500 hover:text-gray-800 transition hidden md:block">Features</a>
                <a href="#demo" class="text-sm text-gray-500 hover:text-gray-800 transition hidden md:block">Try Demo</a>
                <a href="/admin" class="text-sm text-gray-500 hover:text-gray-800 transition hidden md:block">Admin Panel</a>
                <a href="#contact" class="bg-indigo-600 text-white text-sm px-4 py-2 rounded-lg hover:bg-indigo-700 transition font-medium">Get Started</a>
            </div>
        </div>
    </nav>

    {{-- Hero --}}
    <section class="bg-gradient-to-br from-gray-900 via-indigo-950 to-purple-950 text-white py-28 relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,rgba(99,102,241,0.2),transparent_50%)]"></div>
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_bottom_left,rgba(168,85,247,0.15),transparent_50%)]"></div>
        <div class="max-w-6xl mx-auto px-6 relative">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur border border-white/15 rounded-full px-4 py-1.5 text-xs font-medium text-indigo-200 mb-6">
                        <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                        Powered by Laravel 13 + AI
                    </div>
                    <h1 class="text-4xl md:text-5xl font-bold leading-tight mb-6">
                        Add an AI Chatbot<br>
                        <span class="bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">to Any Business</span>
                    </h1>
                    <p class="text-lg text-gray-300 mb-8 leading-relaxed max-w-lg">
                        A drop-in AI assistant that adapts to your industry. Healthcare, e-commerce, real estate &mdash; one configuration change and it transforms completely.
                    </p>
                    <div class="flex flex-wrap gap-3 mb-10">
                        <span class="bg-white/10 backdrop-blur border border-white/15 text-sm px-4 py-2 rounded-full text-gray-200">SSE Streaming</span>
                        <span class="bg-white/10 backdrop-blur border border-white/15 text-sm px-4 py-2 rounded-full text-gray-200">Bilingual AR/EN</span>
                        <span class="bg-white/10 backdrop-blur border border-white/15 text-sm px-4 py-2 rounded-full text-gray-200">Industry Presets</span>
                        <span class="bg-white/10 backdrop-blur border border-white/15 text-sm px-4 py-2 rounded-full text-gray-200">Admin Dashboard</span>
                    </div>
                    <div class="flex flex-wrap gap-4">
                        <a href="#demo" class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-6 py-3 rounded-xl transition shadow-lg shadow-indigo-500/25">
                            Try Live Demo
                        </a>
                        <a href="https://www.upwork.com/freelancers/sajedaakram?mp_source=share" target="_blank" rel="noopener" class="border border-white/20 hover:bg-white/10 text-white font-medium px-6 py-3 rounded-xl transition inline-flex items-center gap-2">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M18.561 13.158c-1.102 0-2.135-.467-3.074-1.227l.228-1.076.008-.042c.207-1.143.849-3.06 2.839-3.06 1.492 0 2.703 1.212 2.703 2.703 0 1.491-1.212 2.702-2.704 2.702zm0-8.14c-2.539 0-4.51 1.649-5.31 4.366-1.22-1.834-2.148-4.036-2.687-5.892H7.828v7.112c-.002 1.406-1.141 2.546-2.547 2.548-1.405-.002-2.543-1.143-2.545-2.548V3.492H0v7.112c0 2.914 2.37 5.303 5.281 5.303 2.913 0 5.283-2.389 5.283-5.303v-1.19c.529 1.107 1.182 2.229 1.974 3.221l-1.673 7.873h2.797l1.213-5.71c1.063.679 2.285 1.109 3.686 1.109 3 0 5.439-2.452 5.439-5.45 0-3-2.439-5.439-5.439-5.439z"/></svg>
                            Hire Me on Upwork
                        </a>
                    </div>
                </div>
                <div class="hidden md:block">
                    <div class="bg-white/5 backdrop-blur border border-white/10 rounded-2xl p-6 shadow-2xl">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-3 h-3 rounded-full bg-red-400"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                            <div class="w-3 h-3 rounded-full bg-green-400"></div>
                            <span class="text-xs text-gray-400 ml-2">LaraChatPilot Widget</span>
                        </div>
                        <div class="space-y-3">
                            <div class="flex justify-end">
                                <div class="bg-indigo-600 text-white text-sm px-4 py-2 rounded-2xl rounded-br-sm max-w-[80%]">What services do you offer?</div>
                            </div>
                            <div class="flex justify-start">
                                <div class="bg-gray-700 text-gray-100 text-sm px-4 py-2 rounded-2xl rounded-bl-sm max-w-[80%]">I can help you with appointments, product info, property listings, and more! What industry are you in?</div>
                            </div>
                            <div class="flex justify-end">
                                <div class="bg-indigo-600 text-white text-sm px-4 py-2 rounded-2xl rounded-br-sm max-w-[80%] text-right" dir="rtl">هل تدعم اللغة العربية؟</div>
                            </div>
                            <div class="flex justify-start">
                                <div class="bg-gray-700 text-gray-100 text-sm px-4 py-2 rounded-2xl rounded-bl-sm max-w-[80%]" dir="rtl">بالتأكيد! أنا أدعم العربية والإنجليزية بشكل كامل. كيف يمكنني مساعدتك؟</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Tech Stack Bar --}}
    <section class="bg-white border-b border-gray-200 py-6">
        <div class="max-w-6xl mx-auto px-6">
            <div class="flex flex-wrap items-center justify-center gap-8 text-sm text-gray-400">
                <span class="font-medium">Built with:</span>
                <span class="flex items-center gap-1.5 text-gray-600 font-medium">Laravel 13</span>
                <span class="flex items-center gap-1.5 text-gray-600 font-medium">Vue.js 3</span>
                <span class="flex items-center gap-1.5 text-gray-600 font-medium">OpenAI / Groq</span>
                <span class="flex items-center gap-1.5 text-gray-600 font-medium">Tailwind CSS</span>
                <span class="flex items-center gap-1.5 text-gray-600 font-medium">SSE Streaming</span>
            </div>
        </div>
    </section>

    {{-- How it Works --}}
    <section class="py-20 bg-white">
        <div class="max-w-6xl mx-auto px-6">
            <h2 class="text-2xl font-bold text-center mb-2">How It Works</h2>
            <p class="text-gray-500 text-center mb-12">Three simple steps to deploy an AI chatbot for any business</p>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center group">
                    <div class="w-14 h-14 bg-indigo-100 text-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-4 text-xl font-bold group-hover:bg-indigo-600 group-hover:text-white transition">1</div>
                    <h3 class="font-semibold text-lg mb-2">Configure</h3>
                    <p class="text-gray-500 text-sm">Choose a preset or write a custom system prompt. Set the language, colors, and behavior &mdash; all from one config file.</p>
                </div>
                <div class="text-center group">
                    <div class="w-14 h-14 bg-indigo-100 text-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-4 text-xl font-bold group-hover:bg-indigo-600 group-hover:text-white transition">2</div>
                    <h3 class="font-semibold text-lg mb-2">Embed</h3>
                    <p class="text-gray-500 text-sm">Drop the Vue.js widget into any Laravel app. One component, fully self-contained. Works with any existing layout.</p>
                </div>
                <div class="text-center group">
                    <div class="w-14 h-14 bg-indigo-100 text-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-4 text-xl font-bold group-hover:bg-indigo-600 group-hover:text-white transition">3</div>
                    <h3 class="font-semibold text-lg mb-2">Launch</h3>
                    <p class="text-gray-500 text-sm">Your AI assistant is live. Monitor conversations, track usage, and view analytics from the admin dashboard.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Features --}}
    <section id="features" class="py-20 bg-gray-50">
        <div class="max-w-6xl mx-auto px-6">
            <h2 class="text-2xl font-bold text-center mb-2">Features</h2>
            <p class="text-gray-500 text-center mb-12">Everything you need for a production-ready AI chatbot</p>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white rounded-xl p-6 border border-gray-200 hover:shadow-lg hover:border-indigo-200 transition group">
                    <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center mb-4 group-hover:bg-indigo-600 transition">
                        <svg class="w-5 h-5 text-indigo-600 group-hover:text-white transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h3 class="font-semibold mb-1">Real-time Streaming</h3>
                    <p class="text-gray-500 text-sm">Responses stream word-by-word using SSE, just like ChatGPT.</p>
                </div>
                <div class="bg-white rounded-xl p-6 border border-gray-200 hover:shadow-lg hover:border-teal-200 transition group">
                    <div class="w-10 h-10 bg-teal-100 rounded-lg flex items-center justify-center mb-4 group-hover:bg-teal-600 transition">
                        <svg class="w-5 h-5 text-teal-600 group-hover:text-white transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/></svg>
                    </div>
                    <h3 class="font-semibold mb-1">Bilingual AR/EN</h3>
                    <p class="text-gray-500 text-sm">Full RTL support for Arabic. Auto-detects language from user input.</p>
                </div>
                <div class="bg-white rounded-xl p-6 border border-gray-200 hover:shadow-lg hover:border-orange-200 transition group">
                    <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center mb-4 group-hover:bg-orange-600 transition">
                        <svg class="w-5 h-5 text-orange-600 group-hover:text-white transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                    </div>
                    <h3 class="font-semibold mb-1">Industry Presets</h3>
                    <p class="text-gray-500 text-sm">Switch between healthcare, e-commerce, real estate &mdash; or create your own.</p>
                </div>
                <div class="bg-white rounded-xl p-6 border border-gray-200 hover:shadow-lg hover:border-purple-200 transition group">
                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mb-4 group-hover:bg-purple-600 transition">
                        <svg class="w-5 h-5 text-purple-600 group-hover:text-white transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                    <h3 class="font-semibold mb-1">Admin Dashboard</h3>
                    <p class="text-gray-500 text-sm">View conversations, usage stats, and monitor chatbot performance.</p>
                </div>
            </div>

            {{-- Extra Feature: Provider Agnostic --}}
            <div class="mt-12 bg-gradient-to-r from-indigo-50 to-purple-50 rounded-2xl border border-indigo-100 p-8">
                <div class="grid md:grid-cols-2 gap-8 items-center">
                    <div>
                        <h3 class="font-bold text-lg mb-2">Provider Agnostic</h3>
                        <p class="text-gray-600 text-sm mb-4">Not locked to any AI provider. Switch between OpenAI, Groq, or local Ollama by changing 3 environment variables. Zero code changes.</p>
                        <div class="flex flex-wrap gap-2">
                            <span class="bg-white text-xs font-medium px-3 py-1 rounded-full border border-gray-200 text-gray-700">OpenAI GPT-4o</span>
                            <span class="bg-white text-xs font-medium px-3 py-1 rounded-full border border-gray-200 text-gray-700">Groq (Free)</span>
                            <span class="bg-white text-xs font-medium px-3 py-1 rounded-full border border-gray-200 text-gray-700">Ollama (Local)</span>
                            <span class="bg-white text-xs font-medium px-3 py-1 rounded-full border border-gray-200 text-gray-700">Claude API</span>
                        </div>
                    </div>
                    <div class="bg-gray-900 rounded-xl p-5 font-mono text-xs text-gray-300 leading-relaxed">
                        <div class="text-gray-500"># .env &mdash; switch provider in seconds</div>
                        <div class="mt-2"><span class="text-indigo-400">OPENAI_BASE_URL</span>=<span class="text-green-400">https://api.groq.com/openai/v1</span></div>
                        <div><span class="text-indigo-400">OPENAI_MODEL</span>=<span class="text-green-400">llama-3.3-70b-versatile</span></div>
                        <div><span class="text-indigo-400">OPENAI_API_KEY</span>=<span class="text-green-400">gsk-your-key</span></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Try It Section --}}
    <section id="demo" class="py-20 bg-white">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <h2 class="text-2xl font-bold mb-2">Try It Live</h2>
            <p class="text-gray-500 mb-4">Click the chat button in the bottom-right corner, or switch presets to see it adapt in real-time</p>
            <p class="text-sm text-gray-400">The preset switcher bar appears above the chat button on desktop</p>
        </div>
    </section>

    {{-- CTA / Contact --}}
    <section id="contact" class="py-20 bg-gradient-to-br from-gray-900 via-indigo-950 to-purple-950 text-white">
        <div class="max-w-3xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold mb-4">Need This for Your Business?</h2>
            <p class="text-gray-300 text-lg mb-8 leading-relaxed">
                I build custom AI chatbots for healthcare, e-commerce, real estate, and more.
                8+ years of Laravel/Vue.js experience. 100% Job Success on Upwork.
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="https://www.upwork.com/freelancers/sajedaakram?mp_source=share" target="_blank" rel="noopener" class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-8 py-3.5 rounded-xl transition shadow-lg shadow-indigo-500/25 text-lg">
                    Hire Me on Upwork
                </a>
                <a href="/admin" class="border border-white/20 hover:bg-white/10 text-white font-medium px-8 py-3.5 rounded-xl transition">
                    View Admin Dashboard
                </a>
            </div>
            <div class="mt-10 flex flex-wrap justify-center gap-6 text-sm text-gray-400">
                <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-green-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    100% Job Success
                </span>
                <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-green-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    70+ Projects Delivered
                </span>
                <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-green-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    Healthcare IT Expert
                </span>
                <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-green-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    5.0 Rating
                </span>
            </div>
        </div>
    </section>

    <footer class="bg-gray-950 text-gray-500 py-6 border-t border-gray-800">
        <div class="max-w-6xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-4 text-sm">
            <div class="flex items-center gap-2">
                <div class="w-6 h-6 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-md flex items-center justify-center">
                    <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                </div>
                <span>Lara<span class="text-gray-400">Chat</span>Pilot</span>
            </div>
            <p>&copy; {{ date('Y') }} LaraChatPilot. Built with Laravel 13 + Vue.js 3.</p>
        </div>
    </footer>

    {{-- Vue.js App Mount Point --}}
    <div id="app"></div>

</body>
</html>
