@extends('layouts.public')

@section('title', 'මුල් ළමාවිය අධ්‍යාපන සහ පෙර පාසල් කළමනාකරණ පද්ධතිය')

@section('content')
<div class="max-w-6xl mx-auto py-2 sm:py-8 space-y-10 sm:space-y-20">

    <!-- HERO SECTION: Common Early Childhood Hub -->
    <div class="rounded-2xl sm:rounded-3xl bg-gradient-to-br from-indigo-50/90 via-white to-purple-50/90 dark:from-indigo-950 dark:via-slate-900 dark:to-purple-950 border border-indigo-100/90 dark:border-indigo-500/20 p-5 sm:p-10 lg:p-12 shadow-xl dark:shadow-2xl relative overflow-hidden transition-colors">
        <!-- Playful Background Glows -->
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-amber-400/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-pink-500/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">
            <div class="lg:col-span-7 space-y-5">
                <!-- Badge -->
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-indigo-50 dark:bg-indigo-500/10 border border-indigo-200 dark:border-indigo-400/30 text-indigo-700 dark:text-indigo-300 text-xs font-bold">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 dark:bg-emerald-400 animate-pulse"></span>
                    <span>ශ්‍රී ලංකා ස්මාර්ට් පෙර පාසල් ජාලය</span>
                </div>

                <h1 class="text-2xl sm:text-4xl lg:text-5xl font-black text-slate-900 dark:text-white tracking-tight leading-snug">
                    දීප්තිමත් අනාගතයක් සඳහා <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-600 via-pink-600 to-indigo-600 dark:from-amber-300 dark:via-pink-300 dark:to-indigo-300">පුංචි මනස පෝෂණය කරමු</span>
                </h1>

                <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed max-w-xl">
                    වයස අවුරුදු 1.5 සිට 5.5 දක්වා දරුවන්ගේ මුල් ළමාවිය සංවර්ධනය සඳහා දෙමාපියන් සහ පෙර පාසල් එකට සම්බන්ධ කරන නවීන Online වේදිකාව. දරුවන් ලියාපදිංචි කිරීම, QR පැමිණීම සලකුණු කිරීම, මාසික ගාස්තු සහ නිල ඇඳුම් පහසුවෙන් එකම තැනකින් කළමනාකරණය කරන්න.
                </p>

                <!-- Action CTAs -->
                <div class="pt-2 flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-3">
                    <a href="{{ route('public.apply') }}" 
                       class="w-full sm:w-auto justify-center px-6 py-3.5 rounded-2xl bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-slate-950 font-black text-xs sm:text-sm shadow-lg shadow-amber-500/30 flex items-center gap-2.5 transition-all hover:scale-[1.02] active:scale-[0.98] cursor-pointer">
                        <i class="fa-solid fa-shapes text-base"></i>
                        <span>පෙර පාසලකට අයදුම් කරන්න</span>
                    </a>

                    <a href="{{ route('login') }}" 
                       class="w-full sm:w-auto justify-center px-5 py-3.5 rounded-2xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 dark:bg-indigo-600/30 dark:hover:bg-indigo-600/50 dark:text-indigo-200 dark:border-indigo-400/30 font-bold text-xs sm:text-sm flex items-center gap-2 transition-all">
                        <i class="fa-solid fa-chalkboard-user text-indigo-600 dark:text-indigo-400"></i>
                        <span>ගුරු / විදුහල්පති පිවිසුම</span>
                    </a>

                    <a href="{{ route('public.lookup') }}" 
                       class="w-full sm:w-auto justify-center px-4 py-3.5 rounded-2xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 shadow-xs dark:bg-slate-800/90 dark:hover:bg-slate-700 dark:text-slate-300 dark:border-slate-700 font-bold text-xs sm:text-sm flex items-center gap-2 transition-all">
                        <i class="fa-solid fa-id-card text-cyan-600 dark:text-cyan-400"></i>
                        <span>දරුවාගේ QR හැඳුනුම්පත</span>
                    </a>
                </div>

                <!-- Trust Points -->
                <div class="pt-4 flex flex-wrap items-center gap-4 sm:gap-6 text-xs text-slate-600 dark:text-slate-400 border-t border-slate-200 dark:border-slate-800/80">
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-shield-heart text-pink-500"></i> සුරක්ෂිත පෙර පාසල් පරිසරය</span>
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-qrcode text-emerald-500"></i> ස්මාර්ට් QR පැමිණීම</span>
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-brain text-amber-500"></i> ක්‍රීඩාව තුළින් ඉගෙනීම</span>
                </div>
            </div>

            <!-- Hero Graphic Feature Card -->
            <div class="lg:col-span-5">
                <div class="rounded-3xl bg-white/90 dark:bg-slate-900/80 border border-slate-200 dark:border-slate-700/80 p-5 sm:p-6 shadow-xl dark:shadow-2xl relative space-y-4 transition-colors">
                    <div class="relative rounded-2xl overflow-hidden aspect-4/3 border border-slate-200 dark:border-slate-700/60 shadow-inner group">
                        <img src="https://images.unsplash.com/photo-1587654780291-39c9404d746b?auto=format&fit=crop&w=800&q=80" 
                             alt="මුල් ළමාවිය ඉගෙනුම" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/20 to-transparent"></div>
                        <div class="absolute bottom-3 left-3 right-3 text-white">
                            <span class="px-2.5 py-0.5 rounded-md text-[10px] font-black bg-amber-400 text-slate-950">
                                සමබර ළමා සංවර්ධනය
                            </span>
                            <p class="text-xs font-bold mt-1.5 text-white">"සෑම දරුවෙකුම ලෝකය සොයා යන අපූරු ගවේෂකයෙකි."</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 text-xs">
                        <div class="p-3 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700/60">
                            <span class="text-[11px] text-slate-500 dark:text-slate-400 font-semibold block">වයස් කාණ්ඩය</span>
                            <span class="text-sm font-black text-amber-600 dark:text-amber-300">අවු. 1.5 - 5.5</span>
                        </div>
                        <div class="p-3 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700/60">
                            <span class="text-[11px] text-slate-500 dark:text-slate-400 font-semibold block">සම්බන්ධිත පෙර පාසල්</span>
                            <span class="text-sm font-black text-emerald-600 dark:text-emerald-400">පෙර පාසල් {{ $schools->count() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SECTION: HOW EARLY CHILDREN LEARN & DEVELOP -->
    <div id="development" class="space-y-10 scroll-mt-24">
        <div class="text-center max-w-3xl mx-auto space-y-2">
            <span class="px-3.5 py-1 rounded-full text-xs font-bold bg-pink-50 dark:bg-pink-500/10 text-pink-700 dark:text-pink-300 border border-pink-200 dark:border-pink-500/20">
                ළමා සංවර්ධන අදියර
            </span>
            <h2 class="text-2xl sm:text-4xl font-black text-slate-900 dark:text-white tracking-tight">
                කුඩා දරුවන් ඉගෙන ගන්නා සහ වැඩෙන ආකාරය
            </h2>
            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 max-w-2xl mx-auto leading-relaxed">
                මුල් ළමාවිය යනු දරුවෙකුගේ මොළය වේගයෙන්ම වර්ධනය වන කාලපරිච්ඡේදයයි. පෙර පාසල් ගමන තුළ දරුවන්ගේ වයස් මට්ටම් අනුව හැකියාවන් වර්ධනය වන ආකාරය මෙසේය.
            </p>
        </div>

        <!-- 4 Age Stages Cards with Rich Descriptions and Imagery -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <!-- STAGE 1: PLAYGROUP / TODDLERS (1.5 - 2.5 yrs) -->
            <div class="rounded-3xl bg-white dark:bg-slate-800/50 border border-slate-200/90 dark:border-slate-700/80 p-6 shadow-md dark:shadow-xl hover:border-pink-400 dark:hover:border-pink-500/40 hover:shadow-lg transition-all flex flex-col justify-between group">
                <div class="space-y-4">
                    <div class="relative rounded-2xl overflow-hidden aspect-16/9 border border-slate-200 dark:border-slate-700/60 shadow-md">
                        <img src="https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=700&q=80" 
                             alt="ක්‍රීඩා කණ්ඩායම - ඉන්ද්‍රිය හුරුව" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute top-3 left-3">
                            <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-pink-500 text-white shadow">
                                වයස අවු. 1.5 - 2.5
                            </span>
                        </div>
                    </div>

                    <div>
                        <span class="text-xs font-bold text-pink-600 dark:text-pink-400 block">1 වන අදියර &bull; ක්‍රීඩා කණ්ඩායම (Playgroup)</span>
                        <h3 class="text-xl font-black text-slate-900 dark:text-white mt-1">ඉන්ද්‍රිය හුරුව සහ මානසික බැඳීම</h3>
                        <p class="text-xs text-slate-600 dark:text-slate-300 mt-2 leading-relaxed">
                            මෙම වයසේ දරුවන් ප්‍රධාන වශයෙන් තම පංචේන්ද්‍රියන් මගින් ඉගෙන ගනී. විවිධ ද්‍රව්‍ය ස්පර්ශ කිරීම, ශබ්දවලට සවන් දීම, වර්ණ හඳුනා ගැනීම සහ ශරීරය චලනය කිරීම තුළින් ලෝකය අත්විඳී.
                        </p>
                    </div>

                    <div class="space-y-2 pt-2 border-t border-slate-100 dark:border-slate-700/60 text-xs text-slate-600 dark:text-slate-300">
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-shapes text-pink-500 mt-0.5"></i>
                            <span><strong>ඉන්ද්‍රිය ක්‍රියාකාරකම්:</strong> ජල ක්‍රීඩා, වැලි, මැටි සහ වර්ණවත් කැට (Blocks) මගින් කුතුහලය වර්ධනය කිරීම.</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-heart text-rose-500 mt-0.5"></i>
                            <span><strong>මානසික සුරක්ෂිතතාව:</strong> ආදරණීය ගුරුවරුන්ගේ රැකවරණය යටතේ නිවසින් පිටත පරිසරයට විශ්වාසයෙන් හුරුවීම.</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-person-walking text-amber-500 mt-0.5"></i>
                            <span><strong>චලන හැකියාවන්:</strong> වළලු ඇමිණීම, බෝල පෙරළීම, සමබරතාව රැකගැනීම සහ ඇඟිලි හුරුව දියුණු කිරීම.</span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-700/60 flex items-center justify-between text-xs text-pink-600 dark:text-pink-300 font-semibold">
                    <span>ප්‍රධාන වර්ධනය: විශ්වාසය සහ ශාරීරික සමබරතාව</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </div>
            </div>

            <!-- STAGE 2: NURSERY (2.5 - 3.5 yrs) -->
            <div class="rounded-3xl bg-white dark:bg-slate-800/50 border border-slate-200/90 dark:border-slate-700/80 p-6 shadow-md dark:shadow-xl hover:border-amber-400 dark:hover:border-amber-500/40 hover:shadow-lg transition-all flex flex-col justify-between group">
                <div class="space-y-4">
                    <div class="relative rounded-2xl overflow-hidden aspect-16/9 border border-slate-200 dark:border-slate-700/60 shadow-md">
                        <img src="https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=700&q=80" 
                             alt="ළදරු අංශය - කතන්දර සහ චිත්‍ර" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute top-3 left-3">
                            <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-amber-500 text-slate-950 shadow">
                                වයස අවු. 2.5 - 3.5
                            </span>
                        </div>
                    </div>

                    <div>
                        <span class="text-xs font-bold text-amber-600 dark:text-amber-400 block">2 වන අදියර &bull; ළදරු අංශය (Nursery)</span>
                        <h3 class="text-xl font-black text-slate-900 dark:text-white mt-1">භාෂා වර්ධනය සහ නිර්මාණශීලී ප්‍රකාශනය</h3>
                        <p class="text-xs text-slate-600 dark:text-slate-300 mt-2 leading-relaxed">
                            දරුවන්ගේ වචන මාලාව වේගයෙන් වර්ධනය වන සහ සෑම දෙයක් ගැනම "ඇයි?" යනුවෙන් ප්‍රශ්න අසන කාලයයි. කතන්දර, චිත්‍ර සහ ක්‍රීඩා තුළින් තම අදහස් ප්‍රකාශ කිරීමට පෙළඹේ.
                        </p>
                    </div>

                    <div class="space-y-2 pt-2 border-t border-slate-100 dark:border-slate-700/60 text-xs text-slate-600 dark:text-slate-300">
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-comments text-amber-500 mt-0.5"></i>
                            <span><strong>භාෂාව සහ ළමා ගීත:</strong> කතන්දර ඇසීම, සිංහල සහ ඉංග්‍රීසි ළමා ගීත ගායනා කිරීම සහ පැහැදිලිව කතා කිරීම.</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-paintbrush text-pink-500 mt-0.5"></i>
                            <span><strong>නිර්මාණශීලීත්වය:</strong> ඇඟිලි වලින් චිත්‍ර ඇඳීම, ක්ලේ (Playdough) හැඩතල සෑදීම සහ වර්ණ මගින් හැඟීම් ප්‍රකාශ කිරීම.</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-users text-cyan-600 dark:text-cyan-400 mt-0.5"></i>
                            <span><strong>සමාජශීලී බව:</strong> සෙල්ලම් බඩු බෙදාහදා ගැනීම, තම වාරය එනතුරු බලා සිටීම සහ නව මිතුරන් ඇති කර ගැනීම.</span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-700/60 flex items-center justify-between text-xs text-amber-600 dark:text-amber-300 font-semibold">
                    <span>ප්‍රධාන වර්ධනය: කථන හැකියාව සහ පරිකල්පනය</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </div>
            </div>

            <!-- STAGE 3: LOWER KINDERGARTEN - LKG (3.5 - 4.5 yrs) -->
            <div class="rounded-3xl bg-white dark:bg-slate-800/50 border border-slate-200/90 dark:border-slate-700/80 p-6 shadow-md dark:shadow-xl hover:border-cyan-400 dark:hover:border-cyan-500/40 hover:shadow-lg transition-all flex flex-col justify-between group">
                <div class="space-y-4">
                    <div class="relative rounded-2xl overflow-hidden aspect-16/9 border border-slate-200 dark:border-slate-700/60 shadow-md">
                        <img src="{{ asset('images/lkg-phonics-blocks.jpg') }}" 
                             alt="පහළ ළදරු පාසල - අකුරු සහ ඉලක්කම්" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute top-3 left-3">
                            <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-cyan-500 text-slate-950 shadow">
                                වයස අවු. 3.5 - 4.5
                            </span>
                        </div>
                    </div>

                    <div>
                        <span class="text-xs font-bold text-cyan-600 dark:text-cyan-400 block">3 වන අදියර &bull; පහළ ළදරු පාසල (LKG)</span>
                        <h3 class="text-xl font-black text-slate-900 dark:text-white mt-1">අකුරු ශබ්ද, ඉලක්කම් සහ සාමූහික ක්‍රීඩා</h3>
                        <p class="text-xs text-slate-600 dark:text-slate-300 mt-2 leading-relaxed">
                            දරුවන් අකුරු හැඩතල සහ ශබ්ද හඳුනා ගැනීමටත්, ප්‍රායෝගික උපකරණ ඇසුරින් ගණන් කිරීමටත්, මිතුරන් සමඟ එක්ව වැඩ කිරීමටත් පටන් ගන්නා අදියරයි.
                        </p>
                    </div>

                    <div class="space-y-2 pt-2 border-t border-slate-100 dark:border-slate-700/60 text-xs text-slate-600 dark:text-slate-300">
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-arrow-down-a-z text-cyan-500 mt-0.5"></i>
                            <span><strong>අකුරු හුරුව (Phonics):</strong> අකුරු හැඩතල හඳුනා ගැනීම සහ රූප සමඟ ආරම්භක ශබ්ද ගැලපීම.</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-arrow-up-1-9 text-emerald-500 mt-0.5"></i>
                            <span><strong>ගණිත හැකියාව:</strong> වස්තූන් ගණන් කිරීම, වර්ණ/හැඩතල අනුව වර්ග කිරීම සහ රටා හඳුනා ගැනීම.</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-handshake text-indigo-500 mt-0.5"></i>
                            <span><strong>සාමූහිකත්වය:</strong> කණ්ඩායම් ක්‍රියාකාරකම්, උපදෙස් පිළිපැදීම සහ අනෙක් දරුවන්ට කරුණාව දැක්වීම.</span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-700/60 flex items-center justify-between text-xs text-cyan-600 dark:text-cyan-300 font-semibold">
                    <span>ප්‍රධාන වර්ධනය: තාර්කික චින්තනය සහ සියුම් ඇඟිලි හුරුව</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </div>
            </div>

            <!-- STAGE 4: UPPER KINDERGARTEN - UKG (4.5 - 5.5 yrs) -->
            <div class="rounded-3xl bg-white dark:bg-slate-800/50 border border-slate-200/90 dark:border-slate-700/80 p-6 shadow-md dark:shadow-xl hover:border-emerald-400 dark:hover:border-emerald-500/40 hover:shadow-lg transition-all flex flex-col justify-between group">
                <div class="space-y-4">
                    <div class="relative rounded-2xl overflow-hidden aspect-16/9 border border-slate-200 dark:border-slate-700/60 shadow-md">
                        <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=700&q=80" 
                             alt="ඉහළ ළදරු පාසල - පාසල් සූදානම" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute top-3 left-3">
                            <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-500 text-slate-950 shadow">
                                වයස අවු. 4.5 - 5.5
                            </span>
                        </div>
                    </div>

                    <div>
                        <span class="text-xs font-bold text-emerald-600 dark:text-emerald-400 block">4 වන අදියර &bull; ඉහළ ළදරු පාසල (UKG)</span>
                        <h3 class="text-xl font-black text-slate-900 dark:text-white mt-1">පාසල් සූදානම, ආත්ම විශ්වාසය සහ ගවේෂණය</h3>
                        <p class="text-xs text-slate-600 dark:text-slate-300 mt-2 leading-relaxed">
                            ප්‍රාථමික පාසලේ 1 ශ්‍රේණියට විශ්වාසයෙන් පිවිසීමට දරුවා සූදානම් කිරීමයි. සරල කියවීම, ලිවීම, මූලික ගණිත සංකල්ප සහ ස්වාධීනව වැඩ කිරීම මෙහිදී පුහුණු කෙරේ.
                        </p>
                    </div>

                    <div class="space-y-2 pt-2 border-t border-slate-100 dark:border-slate-700/60 text-xs text-slate-600 dark:text-slate-300">
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-book-open-reader text-emerald-500 mt-0.5"></i>
                            <span><strong>මූලික කියවීම සහ ලිවීම:</strong> තමන්ගේ නම ලිවීම, සරල වචන කියවීම සහ කෙටි වාක්‍ය තේරුම් ගැනීම.</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-calculator text-amber-500 mt-0.5"></i>
                            <span><strong>ගණිතය සහ පරිසරය:</strong> සරල එකතු කිරීම්, ශාක සහ පරිසරය නිරීක්ෂණය කිරීම සහ විද්‍යාත්මක කුතුහලය.</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-award text-purple-500 mt-0.5"></i>
                            <span><strong>ස්වාධීනත්වය සහ විනය:</strong> තම බඩු බාහිරාදිය පිළිවෙලට තබා ගැනීම, විශ්වාසයෙන් අදහස් දැක්වීම සහ යහපත් පුරුදු.</span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-700/60 flex items-center justify-between text-xs text-emerald-600 dark:text-emerald-300 font-semibold">
                    <span>ප්‍රධාන වර්ධනය: ප්‍රාථමික පාසල් සූදානම සහ ආත්ම විශ්වාසය</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </div>
            </div>

        </div>
    </div>

    <!-- SECTION: 6 CORE PILLARS OF HOLISTIC EARLY CHILDHOOD EDUCATION -->
    <div id="programs" class="space-y-10 scroll-mt-24">
        <div class="text-center max-w-3xl mx-auto space-y-2">
            <span class="px-3.5 py-1 rounded-full text-xs font-bold bg-amber-50 dark:bg-amber-400/10 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-400/20">
                මූලික ඉගෙනුම් කුලුනු
            </span>
            <h2 class="text-2xl sm:text-4xl font-black text-slate-900 dark:text-white tracking-tight">
                අපගේ පෙර පාසල් දරුවන්ට උගන්වන ආකාරය
            </h2>
            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 max-w-2xl mx-auto leading-relaxed">
                කටපාඩම් කරවීම වෙනුවට, ප්‍රීතිමත් ප්‍රායෝගික ක්‍රියාකාරකම් හරහා දරුවාගේ සමස්ත පෞරුෂය ගොඩනැංවීම අපගේ අරමුණයි.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Pillar 1 -->
            <div class="p-6 rounded-3xl bg-white dark:bg-slate-800/40 border border-slate-200 dark:border-slate-700/60 shadow-sm dark:shadow-none hover:shadow-md hover:border-amber-400 dark:hover:border-amber-400/50 transition-all space-y-3">
                <div class="w-12 h-12 rounded-2xl bg-amber-50 dark:bg-amber-400/10 text-amber-600 dark:text-amber-400 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-gamepad"></i>
                </div>
                <h4 class="text-base font-bold text-slate-900 dark:text-white">ක්‍රීඩාව තුළින් ඉගෙනීම</h4>
                <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                    නිවැරදි මඟපෙන්වීමක් සහිත ක්‍රීඩා ක්‍රියාකාරකම් මගින් දරුවන් ගැටලු විසඳීමටත්, නව අදහස් අත්හදා බැලීමටත් පුරුදු වේ.
                </p>
            </div>

            <!-- Pillar 2 -->
            <div class="p-6 rounded-3xl bg-white dark:bg-slate-800/40 border border-slate-200 dark:border-slate-700/60 shadow-sm dark:shadow-none hover:shadow-md hover:border-pink-400 dark:hover:border-pink-400/50 transition-all space-y-3">
                <div class="w-12 h-12 rounded-2xl bg-pink-50 dark:bg-pink-400/10 text-pink-600 dark:text-pink-400 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-music"></i>
                </div>
                <h4 class="text-base font-bold text-slate-900 dark:text-white">සංගීතය, චිත්‍ර සහ නිර්මාණ</h4>
                <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                    ළමා ගීත, නර්තනය සහ චිත්‍ර කලාව හරහා දරුවන්ගේ මතක ශක්තිය, රසවින්දනය සහ නිර්මාණශීලී හැකියාවන් ඔප්නැංවේ.
                </p>
            </div>

            <!-- Pillar 3 -->
            <div class="p-6 rounded-3xl bg-white dark:bg-slate-800/40 border border-slate-200 dark:border-slate-700/60 shadow-sm dark:shadow-none hover:shadow-md hover:border-cyan-400 dark:hover:border-cyan-400/50 transition-all space-y-3">
                <div class="w-12 h-12 rounded-2xl bg-cyan-50 dark:bg-cyan-400/10 text-cyan-600 dark:text-cyan-400 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-language"></i>
                </div>
                <h4 class="text-base font-bold text-slate-900 dark:text-white">ද්විභාෂා සන්නිවේදන හුරුව</h4>
                <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                    මව්බස වන සිංහල භාෂාවට මුල් තැන දෙමින්, දෛනික ඉංග්‍රීසි වචන සහ කථන හුරුව ස්වභාවිකව ලබා දේ.
                </p>
            </div>

            <!-- Pillar 4 -->
            <div class="p-6 rounded-3xl bg-white dark:bg-slate-800/40 border border-slate-200 dark:border-slate-700/60 shadow-sm dark:shadow-none hover:shadow-md hover:border-emerald-400 dark:hover:border-emerald-400/50 transition-all space-y-3">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 dark:bg-emerald-400/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-person-running"></i>
                </div>
                <h4 class="text-base font-bold text-slate-900 dark:text-white">එළිමහන් ක්‍රීඩා සහ ශාරීරික සුවතාව</h4>
                <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                    දිනපතා එළිමහන් ක්‍රීඩා, දිවීම සහ සමබරතා අභ්‍යාස මගින් නිරෝගී ශරීර සෞඛ්‍යයක් සහ ක්‍රියාශීලී බවක් ඇති කරයි.
                </p>
            </div>

            <!-- Pillar 5 -->
            <div class="p-6 rounded-3xl bg-white dark:bg-slate-800/40 border border-slate-200 dark:border-slate-700/60 shadow-sm dark:shadow-none hover:shadow-md hover:border-purple-400 dark:hover:border-purple-400/50 transition-all space-y-3">
                <div class="w-12 h-12 rounded-2xl bg-purple-50 dark:bg-purple-400/10 text-purple-600 dark:text-purple-400 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-heart-pulse"></i>
                </div>
                <h4 class="text-base font-bold text-slate-900 dark:text-white">මානසික සුරක්ෂිතතාව සහ පෝෂණය</h4>
                <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                    සෑම දරුවෙකුටම ආදරය සහ ගෞරවය ලැබෙන පරිසරයක, පෝෂ්‍යදායී ආහාර පුරුදු සහ පිරිසිදුකම හුරු කරවයි.
                </p>
            </div>

            <!-- Pillar 6 -->
            <div class="p-6 rounded-3xl bg-white dark:bg-slate-800/40 border border-slate-200 dark:border-slate-700/60 shadow-sm dark:shadow-none hover:shadow-md hover:border-indigo-400 dark:hover:border-indigo-400/50 transition-all space-y-3">
                <div class="w-12 h-12 rounded-2xl bg-indigo-50 dark:bg-indigo-400/10 text-indigo-600 dark:text-indigo-400 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-qrcode"></i>
                </div>
                <h4 class="text-base font-bold text-slate-900 dark:text-white">ස්මාර්ට් QR පැමිණීමේ පද්ධතිය</h4>
                <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                    දරුවාගේ QR හැඳුනුම්පත ස්කෑන් කර තත්පර කිහිපයකින් පැමිණීම සටහන් කිරීමෙන් දෙමාපියන්ටත් පෙර පාසලටත් විශ්වාසනීය ආරක්ෂාවක් ලැබේ.
                </p>
            </div>
        </div>
    </div>

    <!-- SECTION: MEMBER PRE-SCHOOLS SHOWCASE -->
    <div id="preschools" class="space-y-8 scroll-mt-24">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-cyan-50 dark:bg-cyan-500/10 text-cyan-700 dark:text-cyan-300 border border-cyan-200 dark:border-cyan-500/20">
                    සම්බන්ධිත පෙර පාසල්
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white mt-2">
                    අපගේ සාමාජික පෙර පාසල් බලන්න
                </h2>
                <p class="text-xs text-slate-600 dark:text-slate-400">ඔබේ දරුවා ඇතුළත් කිරීමට විශ්වාසනීය පෙර පාසලක් තෝරා Online අයදුම් කරන්න.</p>
            </div>

            <a href="{{ route('public.apply') }}" 
               class="px-4 py-2 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 shadow-xs dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-slate-200 dark:border-slate-700 text-xs font-bold transition-all flex items-center gap-2 self-start sm:self-auto">
                <span>සියල්ල බලන්න සහ අයදුම් කරන්න</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($schools as $s)
                <div class="rounded-3xl bg-white dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700/80 p-6 flex flex-col justify-between hover:border-indigo-400 dark:hover:border-indigo-500/50 transition-all shadow-md dark:shadow-lg group">
                    <div>
                        <div class="flex items-start justify-between gap-2 mb-3">
                            <div class="w-12 h-12 rounded-2xl gradient-brand text-white flex items-center justify-center text-xl font-bold shadow-md">
                                <i class="fa-solid fa-school"></i>
                            </div>
                            @if($s->is_admission_open)
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/30 flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 dark:bg-emerald-400 animate-pulse"></span>
                                    <span>ඇතුළත් කිරීම් විවෘතයි</span>
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-semibold text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
                                    ළඟදීම විවෘත වේ
                                </span>
                            @endif
                        </div>

                        <h3 class="text-lg font-bold text-slate-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                            {{ $s->name ?: 'සාමාජික පෙර පාසල' }}
                        </h3>
                        @if($s->motto)
                            <p class="text-xs italic text-amber-700 dark:text-amber-300 font-medium mt-1 line-clamp-1">"{{ $s->motto }}"</p>
                        @endif

                        <p class="text-xs text-slate-600 dark:text-slate-300 mt-3 line-clamp-3 leading-relaxed">
                            {{ $s->about_us ?: 'ගුණාත්මක මුල් ළමාවිය අධ්‍යාපනය, ක්‍රීඩා කණ්ඩායම්, ළදරු පන්ති (LKG / UKG) සහ දිවා සුරැකුම් සේවාවන් සඳහා කැපවූ පෙර පාසලකි.' }}
                        </p>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-700/60 space-y-3">
                        <div class="text-[11px] text-slate-500 dark:text-slate-400 space-y-1">
                            @if($s->contact_phone)
                                <p><i class="fa-solid fa-phone text-slate-400 dark:text-slate-500 w-4"></i> {{ $s->contact_phone }}</p>
                            @endif
                            @if($s->address)
                                <p class="truncate"><i class="fa-solid fa-location-dot text-slate-400 dark:text-slate-500 w-4"></i> {{ $s->address }}</p>
                            @endif
                        </div>

                        <a href="{{ route('public.apply', $s->slug ?: $s->registration_token) }}" 
                           class="w-full py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs shadow-md shadow-indigo-600/30 flex items-center justify-center gap-2 transition-all">
                            <i class="fa-solid fa-file-pen text-xs"></i>
                            <span>මෙම පෙර පාසලට අයදුම් කරන්න</span>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-10 text-center text-slate-500 dark:text-slate-400 bg-white dark:bg-slate-800/40 rounded-3xl border border-slate-200 dark:border-slate-700">
                    <i class="fa-solid fa-school text-3xl mb-2 text-slate-400 dark:text-slate-500 block"></i>
                    <p>තවමත් පෙර පාසල් ලියාපදිංචි වී නොමැත.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- CALLOUT BANNER: FOR PRE-SCHOOL PRINCIPALS & STAFF -->
    <div class="rounded-3xl bg-gradient-to-r from-purple-100/70 via-indigo-50/70 to-slate-100/80 dark:from-purple-900/60 dark:via-indigo-900/60 dark:to-slate-900/80 border border-indigo-200/80 dark:border-indigo-500/30 p-6 sm:p-12 shadow-xl dark:shadow-2xl relative overflow-hidden transition-colors">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
            <div class="md:col-span-8 space-y-3">
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-indigo-100 dark:bg-indigo-400/20 text-indigo-700 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-400/30">
                    විදුහල්පති සහ ගුරු ප්‍රවේශය
                </span>
                <h3 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white">
                    ඔබ පෙර පාසල් විදුහල්පතිවරයෙක් හෝ ගුරුවරයෙක්ද?
                </h3>
                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed max-w-xl">
                    ඔබගේ පෙර පාසලේ පන්ති (LKG, UKG), Online අයදුම්පත්, QR පැමිණීම, මාසික ගාස්තු, නිල ඇඳුම් සහ ගුරු නිවාඩු සියල්ල පහසුවෙන් ඔබගේ දුරකථනයෙන්ම කළමනාකරණය කරන්න.
                </p>
                <div class="pt-2 flex flex-wrap items-center gap-3">
                    <a href="{{ route('login') }}" 
                       class="px-6 py-3 rounded-2xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs sm:text-sm font-bold shadow-lg shadow-indigo-600/30 flex items-center gap-2 transition-all">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        <span>ගුරු පිවිසුම (Login)</span>
                    </a>
                    <a href="{{ route('register') }}" 
                       class="px-5 py-3 rounded-2xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 shadow-xs dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-slate-200 dark:border-slate-700 text-xs sm:text-sm font-semibold transition-all flex items-center gap-2">
                        <i class="fa-solid fa-school-flag text-indigo-600 dark:text-indigo-400"></i>
                        <span>ඔබගේ පෙර පාසල ලියාපදිංචි කරන්න</span>
                    </a>
                </div>
            </div>

            <div class="md:col-span-4 flex items-center justify-center">
                <div class="w-36 h-36 rounded-3xl bg-white/80 dark:bg-indigo-500/10 border-2 border-indigo-200 dark:border-indigo-500/30 flex flex-col items-center justify-center text-center p-4 shadow-lg dark:shadow-xl">
                    <i class="fa-solid fa-chalkboard-user text-4xl text-indigo-600 dark:text-indigo-400 mb-2"></i>
                    <span class="text-xs font-black text-slate-900 dark:text-white">ස්මාර්ට් පද්ධතිය</span>
                    <span class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5">සියලුම පෙර පාසල් සඳහා</span>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
