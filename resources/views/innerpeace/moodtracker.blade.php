<x-layouts.app title="AI MoodTracker Lab - Mental Guide">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <div class="max-w-6xl mx-auto px-6 py-12" x-data="moodTrackerApp()">
        
        <!-- ========================================== -->
        <!-- 1. SESSION VIEW (MAIN RECORDING LAB)       -->
        <!-- ========================================== -->
        <div class="space-y-6 relative" x-show="activeView === 'session'" x-transition:enter="transition ease-out duration-300">
            
            <!-- Floating Settings Button (Top Right corner relative to the container) -->
            <button @click="openSettings()" class="absolute right-0 top-0 w-10 h-10 bg-white border border-gray-200 hover:border-teal-500 rounded-xl flex items-center justify-center text-gray-500 hover:text-teal-600 shadow-sm transition-all z-30 cursor-pointer" title="Settings">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
            </button>

            <!-- Centered Timer (Exactly like wireframe) -->
            <div class="flex items-center justify-center mb-6 pt-2">
                <span class="text-3xl font-bold font-mono text-gray-900 tracking-widest" x-text="formatTime(timer)">00:00</span>
            </div>

            <!-- Double Recording Boxes (Matching Wireframe Structural Layout, using Design System) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <!-- Left Recording Panel: Video feed -->
                <div class="bg-gray-50 border border-gray-200 rounded-2xl aspect-[4/3] relative flex items-center justify-center overflow-hidden shadow-sm">
                    <!-- Webcam element -->
                    <video id="webcam-el" autoplay playsinline muted class="absolute inset-0 w-full h-full object-cover hidden"></video>

                    <!-- Placeholder -->
                    <div id="camera-placeholder" class="text-center z-10 p-4 w-full h-full flex flex-col items-center justify-center cursor-pointer transition-colors hover:bg-gray-100" onclick="startRealWebcam()">
                        <div class="w-12 h-12 rounded-full bg-teal-50 text-teal-600 flex items-center justify-center mx-auto mb-3 shadow-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                        </div>
                        <p class="text-xs font-bold text-gray-400">Click to Enable Camera</p>
                    </div>

                    <!-- Audio waveform icon at the bottom-left -->
                    <div class="absolute bottom-4 left-4 w-8 h-8 rounded-full bg-white border border-gray-200 flex items-center justify-center shadow-sm z-20">
                        <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"></path></svg>
                    </div>
                </div>

                <!-- Right Recording Panel: Spectrogram / Wave Visualizer -->
                <div class="bg-gray-50 border border-gray-200 rounded-2xl aspect-[4/3] relative flex items-center justify-center overflow-hidden shadow-sm">
                    <!-- Real-time Sine-wave simulation Canvas -->
                    <canvas id="waveform-canvas" class="absolute inset-0 w-full h-full bg-[#fcfdfe]"></canvas>

                    <!-- Scanning Lines Overlay -->
                    <div class="absolute inset-0 pointer-events-none bg-gradient-to-b from-transparent via-teal-500/5 to-transparent animate-scan z-10" x-show="isRecording"></div>

                    <!-- Audio waveform icon at the bottom-left -->
                    <div class="absolute bottom-4 left-4 w-8 h-8 rounded-full bg-white border border-gray-200 flex items-center justify-center shadow-sm z-20">
                        <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"></path></svg>
                    </div>
                </div>

            </div>

            <!-- Question and Prompt Panel -->
            <div class="space-y-3 pt-2">
                <span class="text-base font-medium text-gray-800 block">Question</span>
                
                <div class="bg-white border border-gray-200 rounded-xl p-6 min-h-[100px] flex items-start shadow-sm">
                    <p class="text-gray-600 leading-relaxed font-medium transition-all"
                       :class="fontSize === 'small' ? 'text-xs md:text-sm' : (fontSize === 'medium' ? 'text-sm md:text-base' : 'text-base md:text-lg')"
                       x-text="language === 'id' ? 'Ceritakan secara detail bagaimana perasaan Anda hari ini? Ceritakan apa saja faktor utama yang paling memengaruhi atau memicu kondisi mental Anda tersebut.' : 'Tell us in detail how you feel today? What are the main factors that most influence or trigger your current mental state?'">
                    </p>
                </div>
            </div>

            <!-- Controls: Start button placed at bottom left -->
            <div class="flex justify-start pt-2 pb-6">
                <button @click="toggleRecording()" 
                        class="px-10 py-3.5 bg-[#0c5959] hover:bg-[#0a4747] text-white font-bold text-sm rounded-xl transition-all shadow-md cursor-pointer flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="!isRecording"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="w-3 h-3 rounded-full bg-white animate-pulse" x-show="isRecording" style="display: none;"></span>
                    <span x-text="isRecording ? 'Stop Recording' : 'Start'">Start</span>
                </button>
            </div>

        </div>

        <!-- ========================================== -->
        <!-- 2. LOADING STATE (AI PROCESSING OVERLAY)   -->
        <!-- ========================================== -->
        <div class="h-[60vh] flex flex-col items-center justify-center text-center space-y-5" x-show="activeView === 'loading'" style="display: none;">
            <div class="w-14 h-14 border-4 border-teal-100 border-t-teal-600 rounded-full animate-spin"></div>
            <div class="space-y-1">
                <h3 class="font-extrabold text-gray-800 text-base">Mengevaluasi Emosi Anda...</h3>
                <p class="text-xs text-gray-500 max-w-xs mx-auto">AI sedang mengukur ekspresi wajah, vokal, dan konten bicaramu.</p>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- 3. SETTINGS VIEW (PANEL OPTIONS)           -->
        <!-- ========================================== -->
        <div class="bg-white border border-gray-200 rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.04)] flex flex-col md:flex-row min-h-[600px] overflow-hidden" x-show="activeView === 'settings'" x-transition:enter="transition ease-out duration-300" style="display: none;">
            
            <!-- Left Sidebar Navigation -->
            <div class="md:w-64 bg-gray-50/50 border-r border-gray-200 flex flex-col justify-between">
                <div class="p-8 space-y-8">
                    <div>
                        <h3 class="text-2xl font-extrabold text-gray-900 tracking-tight">Settings</h3>
                    </div>

                    <nav class="space-y-2">
                        <button @click="settingsTab = 'video'" :class="settingsTab === 'video' ? 'bg-[#0c5959]/10 text-[#0c5959] font-bold' : 'text-gray-500 hover:bg-gray-100 hover:text-gray-900'" class="w-full text-left px-4 py-3 rounded-xl text-sm font-medium transition-all cursor-pointer">Video</button>
                        <button @click="settingsTab = 'audio'" :class="settingsTab === 'audio' ? 'bg-[#0c5959]/10 text-[#0c5959] font-bold' : 'text-gray-500 hover:bg-gray-100 hover:text-gray-900'" class="w-full text-left px-4 py-3 rounded-xl text-sm font-medium transition-all cursor-pointer">Audio</button>
                        <button @click="settingsTab = 'text'" :class="settingsTab === 'text' ? 'bg-[#0c5959]/10 text-[#0c5959] font-bold' : 'text-gray-500 hover:bg-gray-100 hover:text-gray-900'" class="w-full text-left px-4 py-3 rounded-xl text-sm font-medium transition-all cursor-pointer">Teks</button>
                        <button @click="settingsTab = 'question'" :class="settingsTab === 'question' ? 'bg-[#0c5959]/10 text-[#0c5959] font-bold' : 'text-gray-500 hover:bg-gray-100 hover:text-gray-900'" class="w-full text-left px-4 py-3 rounded-xl text-sm font-medium transition-all cursor-pointer">Question & Timer</button>
                    </nav>
                </div>

                <div class="p-6 border-t border-gray-200">
                    <button @click="saveSettings()" class="w-full bg-[#0c5959] hover:bg-[#0a4747] text-white py-3.5 rounded-xl text-center text-sm font-bold shadow-md transition-all cursor-pointer block">
                        Done
                    </button>
                </div>
            </div>

            <!-- Right Content Panels -->
            <div class="flex-1 p-8 md:p-12 bg-white">
                
                <!-- VIDEO TAB -->
                <div class="space-y-8" x-show="settingsTab === 'video'">
                    <!-- Video Preview Area -->
                    <div class="space-y-3">
                        <h4 class="text-sm font-bold text-gray-800">Video Preview</h4>
                        <div class="bg-gray-50 border border-gray-200 rounded-2xl overflow-hidden aspect-[16/9] w-full max-w-2xl flex items-center justify-center shadow-inner">
                            <svg class="w-16 h-16 text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path></svg>
                        </div>
                    </div>

                    <!-- Camera Select -->
                    <div class="space-y-3">
                        <label for="camera-select" class="block text-sm font-bold text-gray-800">Camera</label>
                        <div class="relative max-w-2xl">
                            <select id="camera-select" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3.5 text-sm font-medium text-gray-600 appearance-none cursor-pointer focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500 shadow-sm">
                                <option>USB2.0 HD UVC WebCam</option>
                                <option>Facetime HD Camera</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-400">
                                <svg class="fill-current h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                            </div>
                        </div>
                    </div>

                    <!-- Video Background Options -->
                    <div class="space-y-3">
                        <p class="text-sm font-bold text-gray-800">Video Background</p>
                        <div class="grid grid-cols-3 gap-6 max-w-2xl">
                            <div class="bg-gray-100 border-2 border-teal-500 h-28 rounded-2xl cursor-pointer hover:bg-gray-200 transition-colors shadow-sm"></div>
                            <div class="bg-gray-50 border border-gray-200 h-28 rounded-2xl cursor-pointer hover:border-teal-400 transition-colors shadow-sm"></div>
                            <div class="bg-gray-50 border border-gray-200 h-28 rounded-2xl cursor-pointer hover:border-teal-400 transition-colors shadow-sm"></div>
                        </div>
                    </div>
                </div>

                <!-- AUDIO TAB -->
                <div class="space-y-8" x-show="settingsTab === 'audio'" style="display: none;">
                    
                    <!-- Input / Output Devices Selectors -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-3xl">
                        <div class="space-y-3">
                            <label for="input-device" class="block text-sm font-bold text-gray-800">Input Device</label>
                            <div class="relative">
                                <select id="input-device" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3.5 text-sm font-medium text-gray-600 appearance-none cursor-pointer focus:outline-none focus:border-teal-500 shadow-sm">
                                    <option>Built-in Microphone</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-400">
                                    <svg class="fill-current h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                                </div>
                            </div>
                            
                            <div class="pt-5">
                                <input type="range" class="w-full accent-teal-600 h-1.5 bg-gray-200 rounded-lg appearance-none cursor-pointer" value="70">
                            </div>
                        </div>
                        
                        <div class="space-y-3">
                            <label for="output-device" class="block text-sm font-bold text-gray-800">Output Device</label>
                            <div class="relative">
                                <select id="output-device" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3.5 text-sm font-medium text-gray-600 appearance-none cursor-pointer focus:outline-none focus:border-teal-500 shadow-sm">
                                    <option>Built-in Speakers</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-400">
                                    <svg class="fill-current h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                                </div>
                            </div>

                            <div class="pt-5">
                                <input type="range" class="w-full accent-teal-600 h-1.5 bg-gray-200 rounded-lg appearance-none cursor-pointer" value="80">
                            </div>
                        </div>
                    </div>

                    <!-- Mic Test: Dynamic blue bars visualizer -->
                    <div class="space-y-3 max-w-3xl pt-6">
                        <p class="text-sm font-bold text-gray-800">Mic Test</p>
                        
                        <!-- Horizontal line with vertical pills -->
                        <div class="relative h-28 flex items-end justify-between px-2 pt-4 w-full">
                            <!-- Base line -->
                            <div class="absolute bottom-0 left-0 right-0 h-[2px] bg-gray-200 rounded-full"></div>
                            
                            @php
                                $bars = [5, 15, 25, 45, 60, 30, 20, 15, 35, 55, 75, 45, 25, 10, 20, 40, 65, 85, 50, 30, 15, 5, 25, 45, 55, 35, 15, 10, 30, 50, 70, 40, 20, 15, 35, 60, 80, 50, 25, 15, 5, 20, 40, 50, 30, 10, 5];
                            @endphp
                            @foreach($bars as $height)
                                <div class="w-1.5 bg-teal-500 rounded-t-full relative z-10 transition-all hover:bg-teal-400 cursor-pointer" style="height: {{ $height }}%;"></div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- TEKS TAB -->
                <div class="space-y-8" x-show="settingsTab === 'text'" style="display: none;">
                    
                    <!-- Language select -->
                    <div class="space-y-3 max-w-3xl">
                        <label for="lang-select" class="block text-sm font-bold text-gray-800">Language</label>
                        <div class="relative">
                            <select id="lang-select" x-model="language" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3.5 text-sm font-medium text-gray-600 appearance-none cursor-pointer focus:outline-none focus:border-teal-500 shadow-sm">
                                <option value="id">Bahasa Indonesia</option>
                                <option value="en">English (US)</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-400">
                                <svg class="fill-current h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-3xl">
                        <!-- Font size selection -->
                        <div class="space-y-3">
                            <p class="text-sm font-bold text-gray-800">Font Size</p>
                            <div class="flex gap-3">
                                <button type="button" @click="fontSize = 'small'" :class="fontSize === 'small' ? 'border-teal-600 bg-teal-50 text-teal-700 font-bold' : 'border-gray-200 bg-white text-gray-600 hover:border-teal-400'" class="flex-1 py-2.5 rounded-xl text-sm border transition-all cursor-pointer shadow-sm">Small</button>
                                <button type="button" @click="fontSize = 'medium'" :class="fontSize === 'medium' ? 'border-teal-600 bg-teal-50 text-teal-700 font-bold' : 'border-gray-200 bg-white text-gray-600 hover:border-teal-400'" class="flex-1 py-2.5 rounded-xl text-sm border transition-all cursor-pointer shadow-sm">Medium</button>
                                <button type="button" @click="fontSize = 'big'" :class="fontSize === 'big' ? 'border-teal-600 bg-teal-50 text-teal-700 font-bold' : 'border-gray-200 bg-white text-gray-600 hover:border-teal-400'" class="flex-1 py-2.5 rounded-xl text-sm border transition-all cursor-pointer shadow-sm">Big</button>
                            </div>
                        </div>

                        <!-- Dynamic pratinjau text container -->
                        <div class="bg-gray-50 border border-gray-200 rounded-xl p-6 min-h-[120px] flex items-center justify-center shadow-inner">
                            <span class="text-gray-800 transition-all font-medium text-center"
                                  :class="fontSize === 'small' ? 'text-xs' : (fontSize === 'medium' ? 'text-sm' : 'text-base')"
                                  x-text="language === 'id' ? 'preview ukuran font yang di pilih' : 'preview of selected font size'">
                            </span>
                        </div>
                    </div>

                    <!-- Display Position Selection -->
                    <div class="space-y-3">
                        <p class="text-sm font-bold text-gray-800">Display Position</p>
                        <div class="grid grid-cols-2 gap-6 max-w-md">
                            <!-- Position Top Card -->
                            <div @click="displayPosition = 'top'" :class="displayPosition === 'top' ? 'border-teal-500 bg-teal-50/30' : 'border-gray-200 hover:border-teal-400'" class="border-2 rounded-2xl aspect-square cursor-pointer flex flex-col transition-colors shadow-sm bg-white overflow-hidden">
                                <div class="w-full h-full border-b border-gray-100 flex flex-col p-5 gap-2.5 bg-gray-50/50">
                                    <div class="h-2.5 w-full bg-gray-300 rounded-full"></div>
                                    <div class="h-2.5 w-3/4 bg-gray-300 rounded-full"></div>
                                    <div class="h-2.5 w-1/2 bg-teal-400 rounded-full"></div>
                                </div>
                            </div>

                            <!-- Position Bottom Card -->
                            <div @click="displayPosition = 'bottom'" :class="displayPosition === 'bottom' ? 'border-teal-500 bg-teal-50/30' : 'border-gray-200 hover:border-teal-400'" class="border-2 rounded-2xl aspect-square cursor-pointer flex flex-col justify-end transition-colors shadow-sm bg-white overflow-hidden">
                                <div class="w-full h-1/2 border-t border-gray-100 flex flex-col p-5 gap-2.5 bg-gray-50/50">
                                    <div class="h-2.5 w-full bg-gray-300 rounded-full"></div>
                                    <div class="h-2.5 w-3/4 bg-gray-300 rounded-full"></div>
                                    <div class="h-2.5 w-1/2 bg-teal-400 rounded-full"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- QUESTION & TIMER TAB -->
                <div class="space-y-8" x-show="settingsTab === 'question'" style="display: none;">
                    
                    <!-- Difficulty Dropdown -->
                    <div class="space-y-3">
                        <label for="diff-select" class="block text-sm font-bold text-gray-800">Difficulty</label>
                        <div class="relative max-w-3xl">
                            <select id="diff-select" x-model="difficulty" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3.5 text-sm font-medium text-gray-600 appearance-none cursor-pointer focus:outline-none focus:border-teal-500 shadow-sm">
                                <option value="Easy">Easy</option>
                                <option value="Medium">Medium</option>
                                <option value="Hard">Hard</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-400">
                                <svg class="fill-current h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                            </div>
                        </div>
                    </div>

                    <!-- Number of Question -->
                    <div class="space-y-3">
                        <label for="num-question" class="block text-sm font-bold text-gray-800">Number of Question</label>
                        <input type="number" id="num-question" x-model="questionCount" min="1" max="10"
                               class="w-full max-w-3xl bg-white border border-gray-200 rounded-xl px-4 py-3.5 text-sm font-medium text-gray-800 focus:outline-none focus:border-teal-500 shadow-sm" />
                    </div>

                    <!-- Question Time Limit Inputs -->
                    <div class="space-y-3">
                        <label class="block text-sm font-bold text-gray-800">Question Time Limit</label>
                        <div class="flex items-start gap-5 select-none pt-2">
                            <!-- Minutes Inputs -->
                            <div class="flex flex-col items-center gap-2.5">
                                <div class="flex gap-2">
                                    <div class="w-14 h-16 bg-white border border-gray-200 shadow-sm rounded-xl flex items-center justify-center text-2xl font-bold text-gray-800">0</div>
                                    <div class="w-14 h-16 bg-white border border-gray-200 shadow-sm rounded-xl flex items-center justify-center text-2xl font-bold text-gray-800">1</div>
                                </div>
                                <span class="text-xs text-gray-500 font-bold uppercase tracking-wider">Minute</span>
                            </div>

                            <div class="flex flex-col gap-2.5 pt-4">
                                <div class="w-1.5 h-1.5 bg-gray-300 rounded-full"></div>
                                <div class="w-1.5 h-1.5 bg-gray-300 rounded-full"></div>
                            </div>

                            <!-- Seconds Inputs -->
                            <div class="flex flex-col items-center gap-2.5">
                                <div class="flex gap-2">
                                    <div class="w-14 h-16 bg-white border border-gray-200 shadow-sm rounded-xl flex items-center justify-center text-2xl font-bold text-gray-800">0</div>
                                    <div class="w-14 h-16 bg-white border border-gray-200 shadow-sm rounded-xl flex items-center justify-center text-2xl font-bold text-gray-800">0</div>
                                </div>
                                <span class="text-xs text-gray-500 font-bold uppercase tracking-wider">Second</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- ========================================== -->
        <!-- 4. RESULTS VIEW (AI REPORT GAUGE)          -->
        <!-- ========================================== -->
        <div class="space-y-8" x-show="activeView === 'results'" x-transition:enter="transition ease-out duration-300" style="display: none;">
            
            <!-- Result Container -->
            <div class="max-w-4xl mx-auto relative pt-8 bg-white border border-gray-100 rounded-[2.5rem] p-10 md:p-14 shadow-sm mt-4">
                
                <!-- Export & Share buttons (Top-Right) -->
                <div class="absolute top-8 right-10 flex gap-3">
                    <button class="w-10 h-10 flex items-center justify-center bg-white border border-gray-200 rounded-xl text-gray-400 hover:text-teal-600 hover:border-teal-300 shadow-sm transition-all cursor-pointer" title="Bagikan Hasil">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 10.742l-1.922-.961m0 0a3 3 0 10-3.598 4.314l1.92 1.916m0 0a3 3 0 104.317-3.217l-1.92-1.916m0 0a3 3 0 00-4.317-3.217l1.92 1.916m0 0a3 3 0 103.598-4.314l-1.92.961"></path></svg>
                    </button>
                    <button @click="window.print()" class="w-10 h-10 flex items-center justify-center bg-white border border-gray-200 rounded-xl text-gray-400 hover:text-teal-600 hover:border-teal-300 shadow-sm transition-all cursor-pointer" title="Download PDF">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    </button>
                </div>

                <!-- Dynamic Circular Score Gauge (Center) -->
                <div class="flex justify-center mb-10 mt-6">
                    <div class="relative w-56 h-56 flex items-center justify-center select-none">
                        <svg class="w-full h-full transform -rotate-90 drop-shadow-sm">
                            <circle cx="112" cy="112" r="96" stroke="#f1f5f9" stroke-width="16" fill="transparent" />
                            <circle cx="112" cy="112" r="96" stroke="#0c5959" stroke-width="16" fill="transparent" stroke-linecap="round"
                                    stroke-dasharray="603.18" :stroke-dashoffset="603.18 - (603.18 * score / 100)" class="transition-all duration-1000 ease-out" />
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center flex-col">
                            <span class="text-5xl font-extrabold text-gray-900 tracking-tight" x-text="score + '%'">65%</span>
                        </div>
                    </div>
                </div>

                <!-- Laporan Nilai Deteksi Mental -->
                <div class="w-full bg-white border border-gray-200 rounded-2xl p-6 mb-12 shadow-sm">
                    <h4 class="text-xs font-bold text-gray-800 uppercase tracking-wider mb-5">Nilai Deteksi Mental</h4>
                    
                    <div class="space-y-4 text-sm text-gray-600">
                        <div class="flex justify-between items-center max-w-md border-b border-gray-100 pb-3">
                            <span class="font-medium">Stabilitas Emosi Harian:</span>
                            <span class="font-bold text-teal-700 bg-teal-50 px-3 py-1 rounded-md" x-text="score + '% (Stabil-Normal)'">65% (Stabil-Normal)</span>
                        </div>
                        <div class="flex justify-between items-center max-w-md">
                            <span class="font-medium">Tingkat Stress Vokal:</span>
                            <span class="font-bold text-green-700 bg-green-50 px-3 py-1 rounded-md">24% (Normal)</span>
                        </div>
                    </div>
                </div>

                <!-- Action buttons at the bottom: Back, Retry, PDF -->
                <div class="flex items-center justify-between gap-5 w-full">
                    <a href="{{ route('innerpeace.index') }}" class="flex-1 bg-white border border-gray-200 text-gray-700 py-3.5 rounded-xl font-bold text-sm transition-all cursor-pointer text-center hover:bg-gray-50 shadow-sm">
                        Back
                    </a>
                    <button @click="retrySession()" class="flex-1 bg-white border border-gray-200 text-gray-700 py-3.5 rounded-xl font-bold text-sm transition-all cursor-pointer hover:bg-gray-50 shadow-sm">
                        Retry
                    </button>
                    <button @click="window.print()" class="flex-1 bg-[#0c5959] hover:bg-[#0a4747] text-white py-3.5 rounded-xl font-bold text-sm transition-all shadow-md cursor-pointer">
                        PDF
                    </button>
                </div>

            </div>

        </div>

    </div>

    <!-- ========================================== -->
    <!-- AUDIO CANVAS & WEBCAM INTERACTIVE JS SCRIPT-->
    <!-- ========================================== -->
    <script>
        // Alpine App state machine definition
        function moodTrackerApp() {
            return {
                activeView: 'session', 
                settingsTab: 'video',
                
                // Form States
                difficulty: 'Easy',
                questionCount: 5,
                language: 'id',
                fontSize: 'medium',
                displayPosition: 'bottom',
                
                // Active status
                isRecording: false,
                timer: 0,
                timerInterval: null,
                score: 65,
                
                init() {
                    // Starts at 'session' View to match default user flow
                    this.activeView = 'session';
                },

                openSettings() {
                    this.activeView = 'settings';
                },
                saveSettings() {
                    this.activeView = 'session';
                },
                
                toggleRecording() {
                    if (this.isRecording) {
                        this.stopRecording();
                    } else {
                        this.startRecording();
                    }
                },
                
                startRecording() {
                    this.isRecording = true;
                    this.timer = 0;
                    
                    // Start canvas wave animation
                    startWaveAnimation();
                    
                    // Increment Timer every second
                    this.timerInterval = setInterval(() => {
                        this.timer++;
                    }, 1000);
                },
                
                stopRecording() {
                    this.isRecording = false;
                    clearInterval(this.timerInterval);
                    stopWaveAnimation();
                    
                    // Transition to AI Loading State
                    this.activeView = 'loading';
                    
                    // Random premium score generation
                    this.score = Math.floor(Math.random() * 25) + 60; // range 60-85
                    
                    // Wait 3 seconds to simulate AI analysis
                    setTimeout(() => {
                        this.activeView = 'results';
                    }, 3000);
                },
                
                retrySession() {
                    this.activeView = 'session';
                    this.timer = 0;
                    this.isRecording = false;
                },
                
                formatTime(sec) {
                    const min = Math.floor(sec / 60);
                    const remSec = sec % 60;
                    return `${String(min).padStart(2, '0')}:${String(remSec).padStart(2, '0')}`;
                }
            }
        }

        // --- Simulated/Real Webcam Handler ---
        let webcamStream = null;
        async function startRealWebcam() {
            const videoEl = document.getElementById('webcam-el');
            const placeholder = document.getElementById('camera-placeholder');
            
            try {
                webcamStream = await navigator.mediaDevices.getUserMedia({ video: true });
                videoEl.srcObject = webcamStream;
                videoEl.classList.remove('hidden');
                placeholder.classList.add('hidden');
            } catch (err) {
                console.warn("Camera permission denied, using mock container.", err);
                alert("Tidak dapat mengakses kamera. Menggunakan visualisasi kamera simulasi.");
            }
        }

        // --- Waveform Canvas Animation Code ---
        let canvas, ctx;
        let animationId = null;
        let phases = [0, 0, 0];

        function startWaveAnimation() {
            canvas = document.getElementById('waveform-canvas');
            if (!canvas) return;
            ctx = canvas.getContext('2d');
            
            // Adjust resolution
            canvas.width = canvas.offsetWidth;
            canvas.height = canvas.offsetHeight;
            
            animateWaves();
        }

        function stopWaveAnimation() {
            if (animationId) {
                cancelAnimationFrame(animationId);
            }
            if (ctx && canvas) {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
            }
        }

        function animateWaves() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            
            // Draw clean spectrogram background grid
            ctx.strokeStyle = 'rgba(12, 89, 89, 0.05)';
            ctx.lineWidth = 1;
            for(let x = 0; x < canvas.width; x += 30) {
                ctx.beginPath();
                ctx.moveTo(x, 0);
                ctx.lineTo(x, canvas.height);
                ctx.stroke();
            }
            for(let y = 0; y < canvas.height; y += 30) {
                ctx.beginPath();
                ctx.moveTo(0, y);
                ctx.lineTo(canvas.width, y);
                ctx.stroke();
            }

            // Draw 3 dynamic colored sine waves (representing speech & facial audio frequencies)
            drawSineWave(canvas.height / 2, 4, 0.015, phases[0], 'rgba(12, 89, 89, 0.6)');
            drawSineWave(canvas.height / 2, 8, 0.02, phases[1], 'rgba(0, 204, 204, 0.4)');
            drawSineWave(canvas.height / 2, 3, 0.01, phases[2], 'rgba(154, 214, 193, 0.3)');

            // Increment phase offsets for flowing animation speed
            phases[0] += 0.05;
            phases[1] += 0.07;
            phases[2] += 0.03;

            animationId = requestAnimationFrame(animateWaves);
        }

        function drawSineWave(yCenter, amplitude, frequency, phase, color) {
            ctx.beginPath();
            ctx.strokeStyle = color;
            ctx.lineWidth = 2.5;

            for (let x = 0; x < canvas.width; x++) {
                // Fade at the edges (beautiful smooth entry/exit)
                let envelope = Math.sin((x / canvas.width) * Math.PI);
                let y = yCenter + Math.sin(x * frequency + phase) * amplitude * envelope * 8;
                if (x === 0) {
                    ctx.moveTo(x, y);
                } else {
                    ctx.lineTo(x, y);
                }
            }
            ctx.stroke();
        }

        // Initialize Canvas waves static screen on page load
        window.addEventListener('load', () => {
            const canvasEl = document.getElementById('waveform-canvas');
            if (canvasEl) {
                const initCtx = canvasEl.getContext('2d');
                canvasEl.width = canvasEl.offsetWidth;
                canvasEl.height = canvasEl.offsetHeight;
                
                // Draw static background grid
                initCtx.strokeStyle = 'rgba(12, 89, 89, 0.05)';
                for(let x = 0; x < canvasEl.width; x += 30) {
                    initCtx.beginPath();
                    initCtx.moveTo(x, 0);
                    initCtx.lineTo(x, canvasEl.height);
                    initCtx.stroke();
                }
                for(let y = 0; y < canvasEl.height; y += 30) {
                    initCtx.beginPath();
                    initCtx.moveTo(0, y);
                    initCtx.lineTo(canvasEl.width, y);
                    initCtx.stroke();
                }
                
                // Static wave representation
                initCtx.beginPath();
                initCtx.strokeStyle = 'rgba(12, 89, 89, 0.2)';
                initCtx.lineWidth = 2;
                initCtx.moveTo(0, canvasEl.height / 2);
                initCtx.lineTo(canvasEl.width, canvasEl.height / 2);
                initCtx.stroke();
            }
        });
    </script>

    <!-- Custom CSS animations for scanning line -->
    <style>
        @keyframes scan {
            0% { transform: translateY(-100%); }
            100% { transform: translateY(100%); }
        }
        .animate-scan {
            animation: scan 4s linear infinite;
        }
    </style>

</x-layouts.app>
