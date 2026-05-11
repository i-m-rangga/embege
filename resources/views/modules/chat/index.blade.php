<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ \App\Modules\Core\Services\SeoService::title() }}</title>
    <meta name="description" content="{{ \App\Modules\Core\Services\SeoService::description() }}">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🌱</text></svg>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- Marked.js for Markdown rendering --}}
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }

        /* Chat-specific styles */
        .chat-layout { height: 100vh; display: flex; }
        .chat-sidebar {
            width: 280px;
            min-width: 280px;
            background: hsl(220 13% 10%);
            color: hsl(0 0% 90%);
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease;
        }
        .chat-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: hsl(0 0% 100%);
            min-width: 0;
        }
        .chat-messages {
            flex: 1;
            overflow-y: auto;
            scroll-behavior: smooth;
        }
        .chat-input-area {
            border-top: 1px solid hsl(0 0% 90%);
            background: hsl(0 0% 100%);
        }

        /* Message styles */
        .msg-user { background: hsl(27 94% 97%); }
        .msg-ai { background: hsl(0 0% 100%); }

        /* Markdown rendered content */
        .ai-content h1, .ai-content h2, .ai-content h3 { font-weight: 700; margin: 1em 0 0.5em; }
        .ai-content h1 { font-size: 1.25rem; }
        .ai-content h2 { font-size: 1.125rem; }
        .ai-content h3 { font-size: 1rem; }
        .ai-content p { margin: 0.5em 0; line-height: 1.7; }
        .ai-content ul, .ai-content ol { margin: 0.5em 0; padding-left: 1.5em; }
        .ai-content li { margin: 0.25em 0; line-height: 1.6; }
        .ai-content code {
            background: hsl(220 13% 95%);
            padding: 0.15em 0.4em;
            border-radius: 4px;
            font-size: 0.875em;
            font-family: 'Menlo', 'Consolas', monospace;
        }
        .ai-content pre {
            background: hsl(220 13% 12%);
            color: hsl(0 0% 90%);
            padding: 1em;
            border-radius: 8px;
            overflow-x: auto;
            margin: 0.75em 0;
        }
        .ai-content pre code {
            background: none;
            padding: 0;
            color: inherit;
        }
        .ai-content strong { font-weight: 600; }
        .ai-content a { color: hsl(27 94% 44%); text-decoration: underline; }
        .ai-content blockquote {
            border-left: 3px solid hsl(27 94% 44%);
            padding-left: 1em;
            margin: 0.75em 0;
            color: hsl(0 0% 40%);
        }
        .ai-content table { border-collapse: collapse; margin: 0.75em 0; width: 100%; }
        .ai-content th, .ai-content td { border: 1px solid hsl(0 0% 85%); padding: 0.5em 0.75em; text-align: left; font-size: 0.875rem; }
        .ai-content th { background: hsl(0 0% 96%); font-weight: 600; }

        /* Typing indicator */
        .typing-dot {
            width: 8px; height: 8px;
            background: hsl(27 94% 44%);
            border-radius: 50%;
            animation: typingBounce 1.4s infinite ease-in-out;
        }
        .typing-dot:nth-child(2) { animation-delay: 0.2s; }
        .typing-dot:nth-child(3) { animation-delay: 0.4s; }
        @keyframes typingBounce {
            0%, 80%, 100% { transform: scale(0.6); opacity: 0.4; }
            40% { transform: scale(1); opacity: 1; }
        }

        /* Sidebar item hover */
        .sidebar-item:hover { background: hsl(220 13% 16%); }
        .sidebar-item.active { background: hsl(220 13% 18%); }

        /* Mobile sidebar */
        @media (max-width: 768px) {
            .chat-sidebar {
                position: fixed;
                top: 0; left: 0; bottom: 0;
                z-index: 50;
                transform: translateX(-100%);
            }
            .chat-sidebar.open { transform: translateX(0); }
        }

        /* Scrollbar */
        .chat-messages::-webkit-scrollbar { width: 6px; }
        .chat-messages::-webkit-scrollbar-track { background: transparent; }
        .chat-messages::-webkit-scrollbar-thumb { background: hsl(0 0% 80%); border-radius: 3px; }
        .chat-sidebar::-webkit-scrollbar { width: 4px; }
        .chat-sidebar::-webkit-scrollbar-thumb { background: hsl(220 13% 25%); border-radius: 2px; }
    </style>
</head>
<body class="h-full overflow-hidden font-sans antialiased"
      x-data="chatApp()"
      x-init="init()">

    <div class="chat-layout">

        {{-- ==================== SIDEBAR ==================== --}}
        <aside class="chat-sidebar" :class="{ 'open': sidebarOpen }" id="chat-sidebar">
            {{-- Sidebar Header --}}
            <div class="p-4 border-b border-white/10">
                <button @click="newChat()" class="w-full flex items-center gap-2.5 rounded-lg border border-white/15 px-4 py-2.5 text-sm font-medium hover:bg-white/5 transition-colors" id="btn-new-chat">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    Chat Baru
                </button>
            </div>

            {{-- Conversation List --}}
            <div class="flex-1 overflow-y-auto p-3 space-y-1">
                <template x-for="(conv, idx) in conversations" :key="idx">
                    <button @click="switchConversation(idx); sidebarOpen = false"
                            class="sidebar-item w-full text-left rounded-lg px-3 py-2.5 text-sm truncate transition-colors"
                            :class="currentConvIdx === idx ? 'active' : ''"
                            x-text="conv.title || 'Chat baru'">
                    </button>
                </template>

                <div x-show="conversations.length === 0" class="text-center py-8 text-white/40 text-sm">
                    <p>Belum ada percakapan</p>
                </div>
            </div>

            {{-- Sidebar Footer --}}
            <div class="p-4 border-t border-white/10 space-y-2">
                <a href="/" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm text-white/60 hover:text-white hover:bg-white/5 transition-colors">
                    <span>🏠</span> Kembali ke MBG
                </a>
                <button @click="clearAllConversations()" class="w-full flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm text-white/40 hover:text-red-400 hover:bg-white/5 transition-colors" id="btn-clear-all">
                    <span>🗑️</span> Hapus Semua
                </button>
            </div>
        </aside>

        {{-- Mobile overlay --}}
        <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-black/50 z-40 md:hidden" x-cloak></div>

        {{-- ==================== MAIN CHAT AREA ==================== --}}
        <div class="chat-main">

            {{-- Top Bar --}}
            <header class="flex items-center justify-between px-4 md:px-6 py-3 border-b border-gray-200 bg-white">
                <div class="flex items-center gap-3">
                    {{-- Mobile hamburger --}}
                    <button @click="sidebarOpen = !sidebarOpen" class="md:hidden flex h-9 w-9 items-center justify-center rounded-lg hover:bg-gray-100 transition">
                        <svg class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                        </svg>
                    </button>

                    <div class="flex items-center gap-2.5">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-green-600 to-emerald-600 text-white text-sm font-bold">🌱</span>
                        <div>
                            <h1 class="text-sm font-semibold text-gray-900">Asisten MBG</h1>
                            <p class="text-xs text-gray-500">Gemini AI • Makan Bergizi Gratis</p>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <span class="flex items-center gap-1.5 rounded-full bg-green-50 border border-green-200 px-3 py-1 text-xs font-medium text-green-700">
                        <span class="h-1.5 w-1.5 rounded-full bg-green-500 animate-pulse"></span>
                        Online
                    </span>
                </div>
            </header>

            {{-- Messages Area --}}
            <div class="chat-messages" id="chat-messages" x-ref="messagesContainer">

                {{-- Welcome Screen (no messages) --}}
                <div x-show="currentMessages.length === 0" class="flex flex-col items-center justify-center h-full px-4 py-12" x-cloak>
                    <div class="text-center max-w-lg space-y-6">
                        <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-green-600 to-emerald-600 text-white text-3xl mx-auto shadow-lg">
                            🌱
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900 mb-2">Halo! Saya Asisten MBG 👋</h2>
                            <p class="text-gray-500 leading-relaxed">
                                Tanyakan apa saja seputar program Makan Bergizi Gratis — menu, resep, nutrisi, inventaris, atau informasi program.
                            </p>
                        </div>

                        {{-- Quick prompts --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                            <button @click="sendQuickPrompt('Apa saja menu bergizi yang tersedia hari ini?')"
                                    class="text-left rounded-xl border border-gray-200 bg-white p-4 hover:bg-gray-50 hover:border-gray-300 transition-all group">
                                <p class="text-sm font-medium text-gray-900 mb-1">🍽️ Menu Hari Ini</p>
                                <p class="text-xs text-gray-500">Apa saja menu bergizi yang tersedia?</p>
                            </button>
                            <button @click="sendQuickPrompt('Jelaskan standar gizi AKG untuk anak usia sekolah')"
                                    class="text-left rounded-xl border border-gray-200 bg-white p-4 hover:bg-gray-50 hover:border-gray-300 transition-all group">
                                <p class="text-sm font-medium text-gray-900 mb-1">📊 Standar Gizi AKG</p>
                                <p class="text-xs text-gray-500">Standar gizi untuk anak sekolah</p>
                            </button>
                            <button @click="sendQuickPrompt('Bagaimana cara menjadi mitra dapur MBG?')"
                                    class="text-left rounded-xl border border-gray-200 bg-white p-4 hover:bg-gray-50 hover:border-gray-300 transition-all group">
                                <p class="text-sm font-medium text-gray-900 mb-1">🤝 Jadi Mitra</p>
                                <p class="text-xs text-gray-500">Cara bergabung jadi mitra dapur</p>
                            </button>
                            <button @click="sendQuickPrompt('Berapa dampak program MBG saat ini terhadap gizi anak?')"
                                    class="text-left rounded-xl border border-gray-200 bg-white p-4 hover:bg-gray-50 hover:border-gray-300 transition-all group">
                                <p class="text-sm font-medium text-gray-900 mb-1">📈 Dampak Program</p>
                                <p class="text-xs text-gray-500">Statistik dan dampak program</p>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Messages --}}
                <div x-show="currentMessages.length > 0">
                    <template x-for="(msg, idx) in currentMessages" :key="idx">
                        <div :class="msg.role === 'user' ? 'msg-user' : 'msg-ai'" class="border-b border-gray-100">
                            <div class="max-w-3xl mx-auto px-4 md:px-6 py-6">
                                <div class="flex gap-4">
                                    {{-- Avatar --}}
                                    <div class="shrink-0">
                                        <div x-show="msg.role === 'user'"
                                             class="flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-orange-500 to-amber-500 text-white text-sm font-bold">
                                            U
                                        </div>
                                        <div x-show="msg.role !== 'user'"
                                             class="flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-green-600 to-emerald-600 text-white text-sm">
                                            🌱
                                        </div>
                                    </div>

                                    {{-- Content --}}
                                    <div class="min-w-0 flex-1">
                                        <p class="text-xs font-semibold text-gray-900 mb-1.5"
                                           x-text="msg.role === 'user' ? 'Anda' : 'Asisten MBG'"></p>
                                        <div x-show="msg.role === 'user'" class="text-sm text-gray-700 leading-relaxed whitespace-pre-wrap" x-text="msg.text"></div>
                                        <div x-show="msg.role !== 'user'" class="text-sm text-gray-700 leading-relaxed ai-content" x-html="renderMarkdown(msg.text)"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>

                    {{-- Typing indicator --}}
                    <div x-show="isLoading" class="msg-ai border-b border-gray-100" x-cloak>
                        <div class="max-w-3xl mx-auto px-4 md:px-6 py-6">
                            <div class="flex gap-4">
                                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-green-600 to-emerald-600 text-white text-sm shrink-0">🌱</div>
                                <div>
                                    <p class="text-xs font-semibold text-gray-900 mb-2">Asisten MBG</p>
                                    <div class="flex gap-1.5">
                                        <div class="typing-dot"></div>
                                        <div class="typing-dot"></div>
                                        <div class="typing-dot"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Input Area --}}
            <div class="chat-input-area px-4 md:px-6 py-4">
                <div class="max-w-3xl mx-auto">
                    <form @submit.prevent="sendMessage()" class="relative">
                        <div class="flex items-end gap-3 rounded-2xl border border-gray-300 bg-white p-3 shadow-sm focus-within:border-green-500 focus-within:ring-2 focus-within:ring-green-500/20 transition-all">
                            <textarea x-model="inputText"
                                      x-ref="chatInput"
                                      @keydown.enter.prevent="if (!$event.shiftKey) sendMessage()"
                                      @input="autoResize($event)"
                                      placeholder="Ketik pesan Anda..."
                                      rows="1"
                                      class="flex-1 resize-none border-0 bg-transparent text-sm text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-0"
                                      style="max-height: 150px;"
                                      id="chat-input"
                                      :disabled="isLoading"></textarea>

                            <button type="submit"
                                    :disabled="isLoading || !inputText.trim()"
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl transition-all duration-200"
                                    :class="inputText.trim() && !isLoading
                                        ? 'bg-gradient-to-br from-green-600 to-emerald-600 text-white shadow-sm hover:shadow-md'
                                        : 'bg-gray-100 text-gray-400 cursor-not-allowed'"
                                    id="btn-send">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5"/>
                                </svg>
                            </button>
                        </div>
                        <p class="text-center text-xs text-gray-400 mt-2">
                            Asisten MBG didukung oleh Gemini AI. Tekan Enter untuk kirim, Shift+Enter untuk baris baru.
                        </p>
                    </form>
                </div>
            </div>

        </div>{{-- /chat-main --}}
    </div>{{-- /chat-layout --}}

    <script>
        function chatApp() {
            return {
                // State
                inputText: '',
                isLoading: false,
                sidebarOpen: false,
                conversations: [],
                currentConvIdx: 0,

                get currentMessages() {
                    if (this.conversations.length === 0) return [];
                    return this.conversations[this.currentConvIdx]?.messages || [];
                },

                init() {
                    // Load from localStorage
                    const saved = localStorage.getItem('mbg-chat-conversations');
                    if (saved) {
                        try {
                            this.conversations = JSON.parse(saved);
                        } catch { this.conversations = []; }
                    }

                    if (this.conversations.length === 0) {
                        this.conversations = [{ title: 'Chat baru', messages: [] }];
                    }

                    this.currentConvIdx = 0;
                },

                saveToStorage() {
                    localStorage.setItem('mbg-chat-conversations', JSON.stringify(this.conversations));
                },

                newChat() {
                    this.conversations.unshift({ title: 'Chat baru', messages: [] });
                    this.currentConvIdx = 0;
                    this.saveToStorage();
                    this.sidebarOpen = false;
                },

                switchConversation(idx) {
                    this.currentConvIdx = idx;
                    this.$nextTick(() => this.scrollToBottom());
                },

                clearAllConversations() {
                    if (confirm('Hapus semua percakapan?')) {
                        this.conversations = [{ title: 'Chat baru', messages: [] }];
                        this.currentConvIdx = 0;
                        this.saveToStorage();
                    }
                },

                sendQuickPrompt(text) {
                    this.inputText = text;
                    this.sendMessage();
                },

                async sendMessage() {
                    const text = this.inputText.trim();
                    if (!text || this.isLoading) return;

                    // Add user message
                    const conv = this.conversations[this.currentConvIdx];
                    conv.messages.push({ role: 'user', text });

                    // Update title from first message
                    if (conv.messages.length === 1) {
                        conv.title = text.substring(0, 40) + (text.length > 40 ? '...' : '');
                    }

                    this.inputText = '';
                    this.isLoading = true;
                    this.resetTextarea();
                    this.$nextTick(() => this.scrollToBottom());

                    try {
                        const response = await fetch('/chat/send', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({
                                messages: conv.messages.map(m => ({
                                    role: m.role,
                                    text: m.text
                                }))
                            }),
                        });

                        const data = await response.json();

                        if (data.success) {
                            conv.messages.push({ role: 'model', text: data.reply });
                        } else {
                            conv.messages.push({ role: 'model', text: '⚠️ Terjadi kesalahan. Silakan coba lagi.' });
                        }
                    } catch (err) {
                        conv.messages.push({ role: 'model', text: '⚠️ Gagal menghubungi server. Periksa koneksi Anda.' });
                    }

                    this.isLoading = false;
                    this.saveToStorage();
                    this.$nextTick(() => this.scrollToBottom());
                },

                renderMarkdown(text) {
                    if (!text) return '';
                    try {
                        if (typeof marked !== 'undefined') {
                            marked.setOptions({
                                breaks: true,
                                gfm: true,
                            });
                            return marked.parse(text);
                        }
                    } catch {}
                    // Fallback: basic text
                    return text.replace(/\n/g, '<br>');
                },

                scrollToBottom() {
                    const el = this.$refs.messagesContainer;
                    if (el) el.scrollTop = el.scrollHeight;
                },

                autoResize(e) {
                    e.target.style.height = 'auto';
                    e.target.style.height = Math.min(e.target.scrollHeight, 150) + 'px';
                },

                resetTextarea() {
                    this.$nextTick(() => {
                        const el = this.$refs.chatInput;
                        if (el) {
                            el.style.height = 'auto';
                        }
                    });
                }
            }
        }
    </script>

</body>
</html>
