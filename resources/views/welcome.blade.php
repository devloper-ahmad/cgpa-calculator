<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
 <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                /*! tailwindcss v4.0.7 | MIT License | https://tailwindcss.com */@layer theme{:root,:host{--font-sans:'Instrument Sans',ui-sans-serif,system-ui,sans-serif,"Apple Color Emoji","Segoe UI Emoji","Segoe UI Symbol","Noto Color Emoji";--font-serif:ui-serif,Georgia,Cambria,"Times New Roman",Times,serif;--font-mono:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,"Liberation Mono","Courier New",monospace;--color-red-50:oklch(.971 .013 17.38);--color-red-100:oklch(.936 .032 17.717);--color-red-200:oklch(.885 .062 18.334);--color-red-300:oklch(.808 .114 19.571);--color-red-400:oklch(.704 .191 22.216);--color-red-500:oklch(.637 .237 25.331);--color-red-600:oklch(.577 .245 27.325);--color-red-700:oklch(.505 .213 27.518);--color-red-800:oklch(.444 .177 26.899);--color-red-900:oklch(.396 .141 25.723);--color-red-950:oklch(.258 .092 26.042);--color-orange-50:oklch(.98 .016 73.684);--color-orange-100:oklch(.954 .038 75.164);--color-orange-200:oklch(.901 .076 70.697);--color-orange-300:oklch(.837 .128 66.29);--color-orange-400:oklch(.75 .183 55.934);--color-orange-500:oklch(.705 .213 47.604);--color-orange-600:oklch(.646 .222 41.116);--color-orange-700:oklch(.553 .195 38.402);--color-orange-800:oklch(.47 .157 37.304);--color-orange-900:oklch(.408 .123 38.172);--color-orange-950:oklch(.266 .079 36.259);--color-amber-50:oklch(.987 .022 95.277);--color-amber-100:oklch(.962 .059 95.617);--color-amber-200:oklch(.924 .12 95.746);--color-amber-300:oklch(.879 .169 91.605);--color-amber-400:oklch(.828 .189 84.429);--color-amber-500:oklch(.769 .188 70.08);--color-amber-600:oklch(.666 .179 58.318);--color-amber-700:oklch(.555 .163 48.998);--color-amber-800:oklch(.473 .137 46.201);--color-amber-900:oklch(.414 .112 45.904);--color-amber-950:oklch(.279 .077 45.635);--color-yellow-50:oklch(.987 .026 102.212);--color-yellow-100:oklch(.973 .071 103.193);--color-yellow-200:oklch(.945 .129 101.54);--color-yellow-300:oklch(.905 .182 98.111);--color-yellow-400:oklch(.852 .199 91.936);--color-yellow-500:oklch(.795 .184 86.047);--color-yellow-600:oklch(.681 .162 75.834);--color-yellow-700:oklch(.554 .135 66.442);--color-yellow-800:oklch(.476 .114 61.907);--color-yellow-900:oklch(.421 .095 57.708);--color-yellow-950:oklch(.286 .066 53.813);--color-lime-50:oklch(.986 .031 120.757);--color-lime-100:oklch(.967 .067 122.328);--color-lime-200:oklch(.938 .127 124.321);--color-lime-300:oklch(.897 .196 126.665);--color-lime-400:oklch(.841 .238 128.85);--color-lime-500:oklch(.768 .233 130.85);--color-lime-600:oklch(.648 .2 131.684);--color-lime-700:oklch(.532 .157 131.589);--color-lime-800:oklch(.453 .124 130.933);--color-lime-900:oklch(.405 .101 131.063);--color-lime-950:oklch(.274 .072 132.109);--color-green-50:oklch(.982 .018 155.826);--color-green-100:oklch(.962 .044 156.743);--color-green-200:oklch(.925 .084 155.995);--color-green-300:oklch(.871 .15 154.449);--color-green-400:oklch(.792 .209 151.711);--color-green-500:oklch(.723 .219 149.579);--color-green-600:oklch(.627 .194 149.214);--color-green-700:oklch(.527 .154 150.069);--color-green-800:oklch(.448 .119 151.328);--color-green-900:oklch(.393 .095 152.535);--color-green-950:oklch(.266 .065 152.934);--color-emerald-50:oklch(.979 .021 166.113);--color-emerald-100:oklch(.95 .052 163.051);--color-emerald-200:oklch(.905 .093 164.15);--color-emerald-300:oklch(.845 .143 164.978);--color-emerald-400:oklch(.765 .177 163.223);--color-emerald-500:oklch(.696 .17 162.48);--color-emerald-600:oklch(.596 .145 163.225);--color-emerald-700:oklch(.508 .118 165.612);--color-emerald-800:oklch(.432 .095 166.913);--color-emerald-900:oklch(.378 .077 168.94);--color-emerald-950:oklch(.262 .051 172.552);--color-teal-50:oklch(.984 .014 180.72);--color-teal-100:oklch(.953 .051 180.801);--color-teal-200:oklch(.91 .096 180.426);--color-teal-300:oklch(.855 .138 181.071);--color-teal-400:oklch(.777 .152 181.912);--color-teal-500:oklch(.704 .14 182.503);--color-teal-600:oklch(.6 .118 184.704);--color-teal-700:oklch(.511 .096 186.391);--color-teal-800:oklch(.437 .078 188.216);--color-teal-900:oklch(.386 .063 188.416);--color-teal-950:oklch(.277 .046 192.524);--color-cyan-50:oklch(.984 .019 200.873);--color-cyan-100:oklch(.956 .045 203.388);--color-cyan-200:oklch(.917 .08 205.041);--color-cyan-300:oklch(.865 .127 207.078);--color-cyan-400:oklch(.789 .154 211.53);--color-cyan-500:oklch(.715 .143 215.221);--color-cyan-600:oklch(.609 .126 221.723);--color-cyan-700:oklch(.52 .105 223.128);--color-cyan-800:oklch(.45 .085 224.283);--color-cyan-900:oklch(.398 .07 227.392);--color-cyan-950:oklch(.302 .056 229.695);--color-sky-50:oklch(.977 .013 236.62);--color-sky-100:oklch(.951 .026 236.824);--color-sky-200:oklch(.901 .058 230.902);--color-sky-300:oklch(.828 .111 230.318);--color-sky-400:oklch(.746 .16 232.661);--color-sky-500:oklch(.685 .169 237.323);--color-sky-600:oklch(.588 .158 241.966);--color-sky-700:oklch(.5 .134 242.749);--color-sky-800:oklch(.443 .11 240.79);--color-sky-900:oklch(.391 .09 240.876);--color-sky-950:oklch(.293 .066 243.157);--color-blue-50:oklch(.97 .014 254.604);--color-blue-100:oklch(.932 .032 255.585);--color-blue-200:oklch(.882 .059 254.128);--color-blue-300:oklch(.809 .105 251.813);--color-blue-400:oklch(.707 .165 254.624);--color-blue-500:oklch(.623 .214 259.815);--color-blue-600:oklch(.546 .245 262.881);--color-blue-700:oklch(.488 .243 264.376);--color-blue-800:oklch(.424 .199 265.638);--color-blue-900:oklch(.379 .146 265.522);--color-blue-950:oklch(.282 .091 267.935);--color-indigo-50:oklch(.962 .018 272.314);--color-indigo-100:oklch(.93 .034 272.788);--color-indigo-200:oklch(.87 .065 274.039);--color-indigo-300:oklch(.785 .115 274.713);--color-indigo-400:oklch(.673 .182 276.935);--color-indigo-500:oklch(.585 .233 277.117);--color-indigo-600:oklch(.511 .262 276.966);--color-indigo-700:oklch(.457 .24 277.023);--color-indigo-800:oklch(.398 .195 277.366);--color-indigo-900:oklch(.359 .144 278.697);--color-indigo-950:oklch(.257 .09 281.288);--color-violet-50:oklch(.969 .016 293.756);--color-violet-100:oklch(.943 .029 294.588);--color-violet-200:oklch(.894 .057 293.283);--color-violet-300:oklch(.811 .111 293.571);--color-violet-400:oklch(.702 .183 293.541);--color-violet-500:oklch(.606 .25 292.717);--color-violet-600:oklch(.541 .281 293.009);--color-violet-700:oklch(.491 .27 292.581);--color-violet-800:oklch(.432 .232 292.759);--color-violet-900:oklch(.38 .189 293.745);--color-violet-950:oklch(.283 .141 291.089);--color-purple-50:oklch(.977 .014 308.299);--color-purple-100:oklch(.946 .033 307.174);--color-purple-200:oklch(.902 .063 306.703);--color-purple-300:oklch(.827 .119 306.383);--color-purple-400:oklch(.714 .203 305.504);--color-purple-500:oklch(.627 .265 303.9);--color-purple-600:oklch(.558 .288 302.321);--color-purple-700:oklch(.496 .265 301.924);--color-purple-800:oklch(.438 .218 303.724);--color-purple-900:oklch(.381 .176 304.987);--color-purple-950:oklch(.291 .149 302.717);--color-fuchsia-50:oklch(.977 .017 320.058);--color-fuchsia-100:oklch(.952 .037 318.852);--color-fuchsia-200:oklch(.903 .076 319.62);--color-fuchsia-300:oklch(.833 .145 321.434);--color-fuchsia-400:oklch(.74 .238 322.16);--color-fuchsia-500:oklch(.667 .295 322.15);--color-fuchsia-600:oklch(.591 .293 322.896);--color-fuchsia-700:oklch(.518 .253 323.949);--color-fuchsia-800:oklch(.452 .211 324.591);--color-fuchsia-900:oklch(.401 .17 325.612);--color-fuchsia-950:oklch(.293 .136 325.661);--color-pink-50:oklch(.971 .014 343.198);--color-pink-100:oklch(.948 .028 342.258);--color-pink-200:oklch(.899 .061 343.231);--color-pink-300:oklch(.823 .12 346.018);--color-pink-400:oklch(.718 .202 349.761);--color-pink-500:oklch(.656 .241 354.308);--color-pink-600:oklch(.592 .249 .584);--color-pink-700:oklch(.525 .223 3.958);--color-pink-800:oklch(.459 .187 3.815);--color-pink-900:oklch(.408 .153 2.432);--color-pink-950:oklch(.284 .109 3.907);--color-rose-50:oklch(.969 .015 12.422);--color-rose-100:oklch(.941 .03 12.58);--color-rose-200:oklch(.892 .058 10.001);--color-rose-300:oklch(.81 .117 11.638);--color-rose-400:oklch(.712 .194 13.428);--color-rose-500:oklch(.645 .246 16.439);--color-rose-600:oklch(.586 .253 17.585);--color-rose-700:oklch(.514 .222 16.935);--color-rose-800:oklch(.455 .188 13.697);--color-rose-900:oklch(.41 .159 10.272);--color-rose-950:oklch(.271 .105 12.094);--color-slate-50:oklch(.984 .003 247.858);--color-slate-100:oklch(.968 .007 247.896);--color-slate-200:oklch(.929 .013 255.508);--color-slate-300:oklch(.869 .022 252.894);--color-slate-400:oklch(.704 .04 256.788);--color-slate-500:oklch(.554 .046 257.417);--color-slate-600:oklch(.446 .043 257.281);--color-slate-700:oklch(.372 .044 257.287);--color-slate-800:oklch(.279 .041 260.031);--color-slate-900:oklch(.208 .042 265.755);--color-slate-950:oklch(.129 .042 264.695);--color-gray-50:oklch(.985 .002 247.839);--color-gray-100:oklch(.967 .003 264.542);--color-gray-200:oklch(.928 .006 264.531);--color-gray-300:oklch(.872 .01 258.338);--color-gray-400:oklch(.707 .022 261.325);--color-gray-500:oklch(.551 .027 264.364);--color-gray-600:oklch(.446 .03 256.802);--color-gray-700:oklch(.373 .034 259.733);--color-gray-800:oklch(.278 .033 256.848);--color-gray-900:oklch(.21 .034 264.665);--color-gray-950:oklch(.13 .028 261.692);--color-zinc-50:oklch(.985 0 0);--color-zinc-100:oklch(.967 .001 286.375);--color-zinc-200:oklch(.92 .004 286.32);--color-zinc-300:oklch(.871 .006 286.286);--color-zinc-400:oklch(.705 .015 286.067);--color-zinc-500:oklch(.552 .016 285.938);--color-zinc-600:oklch(.442 .017 285.786);--color-zinc-700:oklch(.37 .013 285.805);--color-zinc-800:oklch(.274 .006 286.033);--color-zinc-900:oklch(.21 .006 285.885);--color-zinc-950:oklch(.141 .005 285.823);--color-neutral-50:oklch(.985 0 0);--color-neutral-100:oklch(.97 0 0);--color-neutral-200:oklch(.922 0 0);--color-neutral-300:oklch(.87 0 0);--color-neutral-400:oklch(.708 0 0);--color-neutral-500:oklch(.556 0 0);--color-neutral-600:oklch(.439 0 0);--color-neutral-700:oklch(.371 0 0);--color-neutral-800:oklch(.269 0 0);--color-neutral-900:oklch(.205 0 0);--color-neutral-950:oklch(.145 0 0);--color-stone-50:oklch(.985 .001 106.423);--color-stone-100:oklch(.97 .001 106.424);--color-stone-200:oklch(.923 .003 48.717);--color-stone-300:oklch(.869 .005 56.366);--color-stone-400:oklch(.709 .01 56.259);--color-stone-500:oklch(.553 .013 58.071);--color-stone-600:oklch(.444 .011 73.639);--color-stone-700:oklch(.374 .01 67.558);--color-stone-800:oklch(.268 .007 34.298);--color-stone-900:oklch(.216 .006 56.043);--color-stone-950:oklch(.147 .004 49.25);--color-black:#000;--color-white:#fff;--spacing:.25rem;--breakpoint-sm:40rem;--breakpoint-md:48rem;--breakpoint-lg:64rem;--breakpoint-xl:80rem;--breakpoint-2xl:96rem;--container-3xs:16rem;--container-2xs:18rem;--container-xs:20rem;--container-sm:24rem;--container-md:28rem;--container-lg:32rem;--container-xl:36rem;--container-2xl:42rem;--container-3xl:48rem;--container-4xl:56rem;--container-5xl:64rem;--container-6xl:72rem;--container-7xl:80rem;--text-xs:.75rem;--text-xs--line-height:calc(1/.75);--text-sm:.875rem;--text-sm--line-height:calc(1.25/.875);--text-base:1rem;--text-base--line-height: 1.5 ;--text-lg:1.125rem;--text-lg--line-height:calc(1.75/1.125);--text-xl:1.25rem;--text-xl--line-height:calc(1.75/1.25);--text-2xl:1.5rem;--text-2xl--line-height:calc(2/1.5);--text-3xl:1.875rem;--text-3xl--line-height: 1.2 ;--text-4xl:2.25rem;--text-4xl--line-height:calc(2.5/2.25);--text-5xl:3rem;--text-5xl--line-height:1;--text-6xl:3.75rem;--text-6xl--line-height:1;--text-7xl:4.5rem;--text-7xl--line-height:1;--text-8xl:6rem;--text-8xl--line-height:1;--text-9xl:8rem;--text-9xl--line-height:1;--font-weight-thin:100;--font-weight-extralight:200;--font-weight-light:300;--font-weight-normal:400;--font-weight-medium:500;--font-weight-semibold:600;--font-weight-bold:700;--font-weight-extrabold:800;--font-weight-black:900;--tracking-tighter:-.05em;--tracking-tight:-.025em;--tracking-normal:0em;--tracking-wide:.025em;--tracking-wider:.05em;--tracking-widest:.1em;--leading-tight:1.25;--leading-snug:1.375;--leading-normal:1.5;--leading-relaxed:1.625;--leading-loose:2;--radius-xs:.125rem;--radius-sm:.25rem;--radius-md:.375rem;--radius-lg:.5rem;--radius-xl:.75rem;--radius-2xl:1rem;--radius-3xl:1.5rem;--radius-4xl:2rem;--shadow-2xs:0 1px #0000000d;--shadow-xs:0 1px 2px 0 #0000000d;--shadow-sm:0 1px 3px 0 #0000001a,0 1px 2px -1px #0000001a;--shadow-md:0 4px 6px -1px #0000001a,0 2px 4px -2px #0000001a;--shadow-lg:0 10px 15px -3px #0000001a,0 4px 6px -4px #0000001a;--shadow-xl:0 20px 25px -5px #0000001a,0 8px 10px -6px #0000001a;--shadow-2xl:0 25px 50px -12px #00000040;--inset-shadow-2xs:inset 0 1px #0000000d;--inset-shadow-xs:inset 0 1px 1px #0000000d;--inset-shadow-sm:inset 0 2px 4px #0000000d;--drop-shadow-xs:0 1px 1px #0000000d;--drop-shadow-sm:0 1px 2px #00000026;--drop-shadow-md:0 3px 3px #0000001f;--drop-shadow-lg:0 4px 4px #00000026;--drop-shadow-xl:0 9px 7px #0000001a;--drop-shadow-2xl:0 25px 25px #00000026;--ease-in:cubic-bezier(.4,0,1,1);--ease-out:cubic-bezier(0,0,.2,1);--ease-in-out:cubic-bezier(.4,0,.2,1);--animate-spin:spin 1s linear infinite;--animate-ping:ping 1s cubic-bezier(0,0,.2,1)infinite;--animate-pulse:pulse 2s cubic-bezier(.4,0,.6,1)infinite;--animate-bounce:bounce 1s infinite;--blur-xs:4px;--blur-sm:8px;--blur-md:12px;--blur-lg:16px;--blur-xl:24px;--blur-2xl:40px;--blur-3xl:64px;--perspective-dramatic:100px;--perspective-near:300px;--perspective-normal:500px;--perspective-midrange:800px;--perspective-distant:1200px;--aspect-video:16/9;--default-transition-duration:.15s;--default-transition-timing-function:cubic-bezier(.4,0,.2,1);--default-font-family:var(--font-sans);--default-font-feature-settings:var(--font-sans--font-feature-settings);--default-font-variation-settings:var(--font-sans--font-variation-settings);--default-mono-font-family:var(--font-mono);--default-mono-font-feature-settings:var(--font-mono--font-feature-settings);--default-mono-font-variation-settings:var(--font-mono--font-variation-settings)}}@layer base{*,:after,:before,::backdrop{box-sizing:border-box;border:0 solid;margin:0;padding:0}::file-selector-button{box-sizing:border-box;border:0 solid;margin:0;padding:0}html,:host{-webkit-text-size-adjust:100%;-moz-tab-size:4;tab-size:4;line-height:1.5;font-family:var(--default-font-family,ui-sans-serif,system-ui,sans-serif,"Apple Color Emoji","Segoe UI Emoji","Segoe UI Symbol","Noto Color Emoji");font-feature-settings:var(--default-font-feature-settings,normal);font-variation-settings:var(--default-font-variation-settings,normal);-webkit-tap-highlight-color:transparent}body{line-height:inherit}hr{height:0;color:inherit;border-top-width:1px}abbr:where([title]){-webkit-text-decoration:underline dotted;text-decoration:underline dotted}h1,h2,h3,h4,h5,h6{font-size:inherit;font-weight:inherit}a{color:inherit;-webkit-text-decoration:inherit;text-decoration:inherit}b,strong{font-weight:bolder}code,kbd,samp,pre{font-family:var(--default-mono-font-family,ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,"Liberation Mono","Courier New",monospace);font-feature-settings:var(--default-mono-font-feature-settings,normal);font-variation-settings:var(--default-mono-font-variation-settings,normal);font-size:1em}small{font-size:80%}sub,sup{vertical-align:baseline;font-size:75%;line-height:0;position:relative}sub{bottom:-.25em}sup{top:-.5em}table{text-indent:0;border-color:inherit;border-collapse:collapse}:-moz-focusring{outline:auto}progress{vertical-align:baseline}summary{display:list-item}ol,ul,menu{list-style:none}img,svg,video,canvas,audio,iframe,embed,object{vertical-align:middle;display:block}img,video{max-width:100%;height:auto}button,input,select,optgroup,textarea{font:inherit;font-feature-settings:inherit;font-variation-settings:inherit;letter-spacing:inherit;color:inherit;opacity:1;background-color:#0000;border-radius:0}::file-selector-button{font:inherit;font-feature-settings:inherit;font-variation-settings:inherit;letter-spacing:inherit;color:inherit;opacity:1;background-color:#0000;border-radius:0}:where(select:is([multiple],[size])) optgroup{font-weight:bolder}:where(select:is([multiple],[size])) optgroup option{padding-inline-start:20px}::file-selector-button{margin-inline-end:4px}::placeholder{opacity:1;color:color-mix(in oklab,currentColor 50%,transparent)}textarea{resize:vertical}::-webkit-search-decoration{-webkit-appearance:none}::-webkit-date-and-time-value{min-height:1lh;text-align:inherit}::-webkit-datetime-edit{display:inline-flex}::-webkit-datetime-edit-fields-wrapper{padding:0}::-webkit-datetime-edit{padding-block:0}::-webkit-datetime-edit-year-field{padding-block:0}::-webkit-datetime-edit-month-field{padding-block:0}::-webkit-datetime-edit-day-field{padding-block:0}::-webkit-datetime-edit-hour-field{padding-block:0}::-webkit-datetime-edit-minute-field{padding-block:0}::-webkit-datetime-edit-second-field{padding-block:0}::-webkit-datetime-edit-millisecond-field{padding-block:0}::-webkit-datetime-edit-meridiem-field{padding-block:0}:-moz-ui-invalid{box-shadow:none}button,input:where([type=button],[type=reset],[type=submit]){-webkit-appearance:button;-moz-appearance:button;appearance:button}::file-selector-button{-webkit-appearance:button;-moz-appearance:button;appearance:button}::-webkit-inner-spin-button{height:auto}::-webkit-outer-spin-button{height:auto}[hidden]:where(:not([hidden=until-found])){display:none!important}}@layer components;@layer utilities{.absolute{position:absolute}.relative{position:relative}.static{position:static}.inset-0{inset:calc(var(--spacing)*0)}.-mt-\[4\.9rem\]{margin-top:-4.9rem}.-mb-px{margin-bottom:-1px}.mb-1{margin-bottom:calc(var(--spacing)*1)}.mb-2{margin-bottom:calc(var(--spacing)*2)}.mb-4{margin-bottom:calc(var(--spacing)*4)}.mb-6{margin-bottom:calc(var(--spacing)*6)}.-ml-8{margin-left:calc(var(--spacing)*-8)}.flex{display:flex}.hidden{display:none}.inline-block{display:inline-block}.inline-flex{display:inline-flex}.table{display:table}.aspect-\[335\/376\]{aspect-ratio:335/376}.h-1{height:calc(var(--spacing)*1)}.h-1\.5{height:calc(var(--spacing)*1.5)}.h-2{height:calc(var(--spacing)*2)}.h-2\.5{height:calc(var(--spacing)*2.5)}.h-3{height:calc(var(--spacing)*3)}.h-3\.5{height:calc(var(--spacing)*3.5)}.h-14{height:calc(var(--spacing)*14)}.h-14\.5{height:calc(var(--spacing)*14.5)}.min-h-screen{min-height:100vh}.w-1{width:calc(var(--spacing)*1)}.w-1\.5{width:calc(var(--spacing)*1.5)}.w-2{width:calc(var(--spacing)*2)}.w-2\.5{width:calc(var(--spacing)*2.5)}.w-3{width:calc(var(--spacing)*3)}.w-3\.5{width:calc(var(--spacing)*3.5)}.w-\[448px\]{width:448px}.w-full{width:100%}.max-w-\[335px\]{max-width:335px}.max-w-none{max-width:none}.flex-1{flex:1}.shrink-0{flex-shrink:0}.translate-y-0{--tw-translate-y:calc(var(--spacing)*0);translate:var(--tw-translate-x)var(--tw-translate-y)}.transform{transform:var(--tw-rotate-x)var(--tw-rotate-y)var(--tw-rotate-z)var(--tw-skew-x)var(--tw-skew-y)}.flex-col{flex-direction:column}.flex-col-reverse{flex-direction:column-reverse}.items-center{align-items:center}.justify-center{justify-content:center}.justify-end{justify-content:flex-end}.gap-3{gap:calc(var(--spacing)*3)}.gap-4{gap:calc(var(--spacing)*4)}:where(.space-x-1>:not(:last-child)){--tw-space-x-reverse:0;margin-inline-start:calc(calc(var(--spacing)*1)*var(--tw-space-x-reverse));margin-inline-end:calc(calc(var(--spacing)*1)*calc(1 - var(--tw-space-x-reverse)))}.overflow-hidden{overflow:hidden}.rounded-full{border-radius:3.40282e38px}.rounded-sm{border-radius:var(--radius-sm)}.rounded-t-lg{border-top-left-radius:var(--radius-lg);border-top-right-radius:var(--radius-lg)}.rounded-br-lg{border-bottom-right-radius:var(--radius-lg)}.rounded-bl-lg{border-bottom-left-radius:var(--radius-lg)}.border{border-style:var(--tw-border-style);border-width:1px}.border-\[\#19140035\]{border-color:#19140035}.border-\[\#e3e3e0\]{border-color:#e3e3e0}.border-black{border-color:var(--color-black)}.border-transparent{border-color:#0000}.bg-\[\#1b1b18\]{background-color:#1b1b18}.bg-\[\#FDFDFC\]{background-color:#fdfdfc}.bg-\[\#dbdbd7\]{background-color:#dbdbd7}.bg-\[\#fff2f2\]{background-color:#fff2f2}.bg-white{background-color:var(--color-white)}.p-6{padding:calc(var(--spacing)*6)}.px-5{padding-inline:calc(var(--spacing)*5)}.py-1{padding-block:calc(var(--spacing)*1)}.py-1\.5{padding-block:calc(var(--spacing)*1.5)}.py-2{padding-block:calc(var(--spacing)*2)}.pb-12{padding-bottom:calc(var(--spacing)*12)}.text-sm{font-size:var(--text-sm);line-height:var(--tw-leading,var(--text-sm--line-height))}.text-\[13px\]{font-size:13px}.leading-\[20px\]{--tw-leading:20px;line-height:20px}.leading-normal{--tw-leading:var(--leading-normal);line-height:var(--leading-normal)}.font-medium{--tw-font-weight:var(--font-weight-medium);font-weight:var(--font-weight-medium)}.text-\[\#1b1b18\]{color:#1b1b18}.text-\[\#706f6c\]{color:#706f6c}.text-\[\#F53003\],.text-\[\#f53003\]{color:#f53003}.text-white{color:var(--color-white)}.underline{text-decoration-line:underline}.underline-offset-4{text-underline-offset:4px}.opacity-100{opacity:1}.shadow-\[0px_0px_1px_0px_rgba\(0\,0\,0\,0\.03\)\,0px_1px_2px_0px_rgba\(0\,0\,0\,0\.06\)\]{--tw-shadow:0px 0px 1px 0px var(--tw-shadow-color,#00000008),0px 1px 2px 0px var(--tw-shadow-color,#0000000f);box-shadow:var(--tw-inset-shadow),var(--tw-inset-ring-shadow),var(--tw-ring-offset-shadow),var(--tw-ring-shadow),var(--tw-shadow)}.shadow-\[inset_0px_0px_0px_1px_rgba\(26\,26\,0\,0\.16\)\]{--tw-shadow:inset 0px 0px 0px 1px var(--tw-shadow-color,#1a1a0029);box-shadow:var(--tw-inset-shadow),var(--tw-inset-ring-shadow),var(--tw-ring-offset-shadow),var(--tw-ring-shadow),var(--tw-shadow)}.\!filter{filter:var(--tw-blur,)var(--tw-brightness,)var(--tw-contrast,)var(--tw-grayscale,)var(--tw-hue-rotate,)var(--tw-invert,)var(--tw-saturate,)var(--tw-sepia,)var(--tw-drop-shadow,)!important}.filter{filter:var(--tw-blur,)var(--tw-brightness,)var(--tw-contrast,)var(--tw-grayscale,)var(--tw-hue-rotate,)var(--tw-invert,)var(--tw-saturate,)var(--tw-sepia,)var(--tw-drop-shadow,)}.transition-all{transition-property:all;transition-timing-function:var(--tw-ease,var(--default-transition-timing-function));transition-duration:var(--tw-duration,var(--default-transition-duration))}.transition-opacity{transition-property:opacity;transition-timing-function:var(--tw-ease,var(--default-transition-timing-function));transition-duration:var(--tw-duration,var(--default-transition-duration))}.delay-300{transition-delay:.3s}.duration-750{--tw-duration:.75s;transition-duration:.75s}.not-has-\[nav\]\:hidden:not(:has(:is(nav))){display:none}.before\:absolute:before{content:var(--tw-content);position:absolute}.before\:top-0:before{content:var(--tw-content);top:calc(var(--spacing)*0)}.before\:top-1\/2:before{content:var(--tw-content);top:50%}.before\:bottom-0:before{content:var(--tw-content);bottom:calc(var(--spacing)*0)}.before\:bottom-1\/2:before{content:var(--tw-content);bottom:50%}.before\:left-\[0\.4rem\]:before{content:var(--tw-content);left:.4rem}.before\:border-l:before{content:var(--tw-content);border-left-style:var(--tw-border-style);border-left-width:1px}.before\:border-\[\#e3e3e0\]:before{content:var(--tw-content);border-color:#e3e3e0}@media (hover:hover){.hover\:border-\[\#1915014a\]:hover{border-color:#1915014a}.hover\:border-\[\#19140035\]:hover{border-color:#19140035}.hover\:border-black:hover{border-color:var(--color-black)}.hover\:bg-black:hover{background-color:var(--color-black)}}@media (width>=64rem){.lg\:-mt-\[6\.6rem\]{margin-top:-6.6rem}.lg\:mb-0{margin-bottom:calc(var(--spacing)*0)}.lg\:mb-6{margin-bottom:calc(var(--spacing)*6)}.lg\:-ml-px{margin-left:-1px}.lg\:ml-0{margin-left:calc(var(--spacing)*0)}.lg\:block{display:block}.lg\:aspect-auto{aspect-ratio:auto}.lg\:w-\[438px\]{width:438px}.lg\:max-w-4xl{max-width:var(--container-4xl)}.lg\:grow{flex-grow:1}.lg\:flex-row{flex-direction:row}.lg\:justify-center{justify-content:center}.lg\:rounded-t-none{border-top-left-radius:0;border-top-right-radius:0}.lg\:rounded-tl-lg{border-top-left-radius:var(--radius-lg)}.lg\:rounded-r-lg{border-top-right-radius:var(--radius-lg);border-bottom-right-radius:var(--radius-lg)}.lg\:rounded-br-none{border-bottom-right-radius:0}.lg\:p-8{padding:calc(var(--spacing)*8)}.lg\:p-20{padding:calc(var(--spacing)*20)}}@media (prefers-color-scheme:dark){.dark\:block{display:block}.dark\:hidden{display:none}.dark\:border-\[\#3E3E3A\]{border-color:#3e3e3a}.dark\:border-\[\#eeeeec\]{border-color:#eeeeec}.dark\:bg-\[\#0a0a0a\]{background-color:#0a0a0a}.dark\:bg-\[\#1D0002\]{background-color:#1d0002}.dark\:bg-\[\#3E3E3A\]{background-color:#3e3e3a}.dark\:bg-\[\#161615\]{background-color:#161615}.dark\:bg-\[\#eeeeec\]{background-color:#eeeeec}.dark\:text-\[\#1C1C1A\]{color:#1c1c1a}.dark\:text-\[\#A1A09A\]{color:#a1a09a}.dark\:text-\[\#EDEDEC\]{color:#ededec}.dark\:text-\[\#F61500\]{color:#f61500}.dark\:text-\[\#FF4433\]{color:#f43}.dark\:shadow-\[inset_0px_0px_0px_1px_\#fffaed2d\]{--tw-shadow:inset 0px 0px 0px 1px var(--tw-shadow-color,#fffaed2d);box-shadow:var(--tw-inset-shadow),var(--tw-inset-ring-shadow),var(--tw-ring-offset-shadow),var(--tw-ring-shadow),var(--tw-shadow)}.dark\:before\:border-\[\#3E3E3A\]:before{content:var(--tw-content);border-color:#3e3e3a}@media (hover:hover){.dark\:hover\:border-\[\#3E3E3A\]:hover{border-color:#3e3e3a}.dark\:hover\:border-\[\#62605b\]:hover{border-color:#62605b}.dark\:hover\:border-white:hover{border-color:var(--color-white)}.dark\:hover\:bg-white:hover{background-color:var(--color-white)}}}@starting-style{.starting\:translate-y-4{--tw-translate-y:calc(var(--spacing)*4);translate:var(--tw-translate-x)var(--tw-translate-y)}}@starting-style{.starting\:translate-y-6{--tw-translate-y:calc(var(--spacing)*6);translate:var(--tw-translate-x)var(--tw-translate-y)}}@starting-style{.starting\:opacity-0{opacity:0}}}@keyframes spin{to{transform:rotate(360deg)}}@keyframes ping{75%,to{opacity:0;transform:scale(2)}}@keyframes pulse{50%{opacity:.5}}@keyframes bounce{0%,to{animation-timing-function:cubic-bezier(.8,0,1,1);transform:translateY(-25%)}50%{animation-timing-function:cubic-bezier(0,0,.2,1);transform:none}}@property --tw-translate-x{syntax:"*";inherits:false;initial-value:0}@property --tw-translate-y{syntax:"*";inherits:false;initial-value:0}@property --tw-translate-z{syntax:"*";inherits:false;initial-value:0}@property --tw-rotate-x{syntax:"*";inherits:false;initial-value:rotateX(0)}@property --tw-rotate-y{syntax:"*";inherits:false;initial-value:rotateY(0)}@property --tw-rotate-z{syntax:"*";inherits:false;initial-value:rotateZ(0)}@property --tw-skew-x{syntax:"*";inherits:false;initial-value:skewX(0)}@property --tw-skew-y{syntax:"*";inherits:false;initial-value:skewY(0)}@property --tw-space-x-reverse{syntax:"*";inherits:false;initial-value:0}@property --tw-border-style{syntax:"*";inherits:false;initial-value:solid}@property --tw-leading{syntax:"*";inherits:false}@property --tw-font-weight{syntax:"*";inherits:false}@property --tw-shadow{syntax:"*";inherits:false;initial-value:0 0 #0000}@property --tw-shadow-color{syntax:"*";inherits:false}@property --tw-inset-shadow{syntax:"*";inherits:false;initial-value:0 0 #0000}@property --tw-inset-shadow-color{syntax:"*";inherits:false}@property --tw-ring-color{syntax:"*";inherits:false}@property --tw-ring-shadow{syntax:"*";inherits:false;initial-value:0 0 #0000}@property --tw-inset-ring-color{syntax:"*";inherits:false}@property --tw-inset-ring-shadow{syntax:"*";inherits:false;initial-value:0 0 #0000}@property --tw-ring-inset{syntax:"*";inherits:false}@property --tw-ring-offset-width{syntax:"<length>";inherits:false;initial-value:0}@property --tw-ring-offset-color{syntax:"*";inherits:false;initial-value:#fff}@property --tw-ring-offset-shadow{syntax:"*";inherits:false;initial-value:0 0 #0000}@property --tw-blur{syntax:"*";inherits:false}@property --tw-brightness{syntax:"*";inherits:false}@property --tw-contrast{syntax:"*";inherits:false}@property --tw-grayscale{syntax:"*";inherits:false}@property --tw-hue-rotate{syntax:"*";inherits:false}@property --tw-invert{syntax:"*";inherits:false}@property --tw-opacity{syntax:"*";inherits:false}@property --tw-saturate{syntax:"*";inherits:false}@property --tw-sepia{syntax:"*";inherits:false}@property --tw-drop-shadow{syntax:"*";inherits:false}@property --tw-duration{syntax:"*";inherits:false}@property --tw-content{syntax:"*";inherits:false;initial-value:""}
            </style>
        @endif
    </head>
     <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            playfair: ["Playfair Display", "serif"],
            dm: ["DM Sans", "sans-serif"],
          },
          colors: {
            forest: {
              950: "#061a0d",
              900: "#0a3d1f",
              800: "#0d4f28",
              700: "#1a6b3a",
              600: "#2d9e58",
              500: "#3ab76a",
            },
            gold: {
              300: "#f0d080",
              400: "#e8b84b",
              500: "#c8922a",
              600: "#a8781e",
            },
            cream: {
              50:  "#fefcf8",
              100: "#faf6ee",
              200: "#f2ead8",
            }
          },
          animation: {
            "fade-up": "fadeUp 0.6s ease both",
            "fade-up-2": "fadeUp 0.6s 0.15s ease both",
            "fade-up-3": "fadeUp 0.6s 0.3s ease both",
            pulse2: "pulse2 2s ease-in-out infinite",
          },
          keyframes: {
            fadeUp: {
              "0%":   { opacity: "0", transform: "translateY(18px)" },
              "100%": { opacity: "1", transform: "translateY(0)" },
            },
            pulse2: {
              "0%,100%": { transform: "scale(1)",   opacity: "1"   },
              "50%":     { transform: "scale(1.45)", opacity: "0.55" },
            },
          },
          backgroundImage: {
            "hero-gradient": "radial-gradient(ellipse 68% 58% at 18% 42%, rgba(26,107,58,0.15) 0%, transparent 68%), radial-gradient(ellipse 52% 52% at 82% 20%, rgba(200,146,42,0.08) 0%, transparent 60%), linear-gradient(155deg, #f5f0e8 0%, #eaf2ed 45%, #ddeee4 100%)",
            "dark-gradient": "linear-gradient(135deg, #0a3d1f 0%, #1a6b3a 100%)",
          },
          boxShadow: {
            "card": "0 8px 40px rgba(10,61,31,0.12), 0 2px 8px rgba(10,61,31,0.06)",
            "card-hover": "0 16px 50px rgba(10,61,31,0.18), 0 4px 12px rgba(10,61,31,0.1)",
            "btn": "0 4px 16px rgba(10,61,31,0.28)",
            "btn-hover": "0 8px 24px rgba(10,61,31,0.38)",
          }
        }
      }
    }
  </script>
  <style>
    body { font-family: "DM Sans", sans-serif; }
    .font-playfair { font-family: "Playfair Display", serif; }
  </style>
</head>
<body class="bg-cream-100 text-forest-900 overflow-x-hidden">

<!-- ══════════════════════════════════════════
     ANNOUNCEMENT BAR
══════════════════════════════════════════ -->
<div class="bg-gold-500 text-forest-900 text-center py-2 px-4 text-xs font-bold tracking-wider">
  🌾 &nbsp;UAF Sub-Campus Depalpur, Okara — Official Academic Portal &nbsp;·&nbsp; Session 2025–26
</div>

<!-- ══════════════════════════════════════════
     HEADER / NAV
══════════════════════════════════════════ -->
<header class="sticky top-0 z-50 bg-forest-900/95 backdrop-blur-md border-b border-gold-500/25" id="mainHeader">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between h-16 lg:h-[70px]">

      <!-- Brand -->
      <a href="#" class="flex items-center gap-3 group">
        <div class="w-11 h-11 rounded-full bg-gold-500 flex items-center justify-center shrink-0 font-playfair text-base font-black text-forest-900 shadow-[0_0_0_3px_rgba(200,146,42,0.25)] group-hover:bg-gold-400 transition-colors">UAF</div>
        <div class="leading-tight">
          <div class="font-playfair text-white text-sm font-bold">UAF Okara Campus</div>
          <div class="text-white/50 text-[0.6rem] tracking-widest uppercase">University of Agriculture, Faisalabad Okara Campus</div>
        </div>
      </a>

      <!-- Desktop Nav -->
      <nav class="hidden md:flex items-center gap-1">
        <a href="#" class="text-gold-400 text-sm font-medium px-3 py-1.5 rounded-lg">Home</a>
        <a href="#gallery" class="text-white/70 hover:text-white hover:bg-white/8 text-sm font-medium px-3 py-1.5 rounded-lg transition-colors">Campus</a>
        <a href="#features" class="text-white/70 hover:text-white hover:bg-white/8 text-sm font-medium px-3 py-1.5 rounded-lg transition-colors">Features</a>
        <a href="#how" class="text-white/70 hover:text-white hover:bg-white/8 text-sm font-medium px-3 py-1.5 rounded-lg transition-colors">How It Works</a>
        <a href="#contact" class="text-white/70 hover:text-white hover:bg-white/8 text-sm font-medium px-3 py-1.5 rounded-lg transition-colors">Contact</a>
        <a href="#search" class="ml-2 bg-gold-500 hover:bg-gold-400 text-forest-900 text-sm font-bold px-4 py-2 rounded-lg transition-colors shadow-btn hover:shadow-btn-hover">Calculate CGPA</a>
        @auth
          @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="ml-1 border border-white/25 text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-white/10 transition-colors">Admin</a>
          @else
            <a href="{{ route('dashboard') }}" class="ml-1 border border-white/25 text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-white/10 transition-colors">Dashboard</a>
          @endif
        @else
          <a href="{{ route('login') }}" class="ml-1 border border-white/25 text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-white/10 transition-colors">Admin Login</a>
        @endauth
      </nav>

      <!-- Hamburger -->
      <button onclick="document.getElementById('mobileMenu').classList.toggle('hidden')" class="md:hidden p-2 text-white" aria-label="Toggle Menu">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
      </button>
    </div>
  </div>

  <!-- Mobile Menu -->
  <div id="mobileMenu" class="hidden md:hidden bg-forest-900/99 border-t border-gold-500/15 px-4 pb-4">
    <a href="#" class="block text-white/80 py-3 text-sm border-b border-white/6 font-medium">Home</a>
    <a href="#gallery" onclick="document.getElementById('mobileMenu').classList.add('hidden')" class="block text-white/80 py-3 text-sm border-b border-white/6 font-medium">Campus</a>
    <a href="#features" onclick="document.getElementById('mobileMenu').classList.add('hidden')" class="block text-white/80 py-3 text-sm border-b border-white/6 font-medium">Features</a>
    <a href="#how" onclick="document.getElementById('mobileMenu').classList.add('hidden')" class="block text-white/80 py-3 text-sm border-b border-white/6 font-medium">How It Works</a>
    <a href="#contact" onclick="document.getElementById('mobileMenu').classList.add('hidden')" class="block text-white/80 py-3 text-sm border-b border-white/6 font-medium">Contact</a>
    <a href="#search" onclick="document.getElementById('mobileMenu').classList.add('hidden')" class="block text-gold-400 py-3 text-sm font-bold">Calculate CGPA →</a>
  </div>
</header>

<!-- ══════════════════════════════════════════
     HERO
══════════════════════════════════════════ -->
<section class="relative min-h-[calc(100vh-98px)] flex items-center justify-center overflow-hidden bg-hero-gradient" id="search">

  <!-- Decorative SVG rings -->
  <svg class="absolute right-[-80px] top-1/2 -translate-y-1/2 w-[420px] h-[420px] opacity-[0.055] pointer-events-none hidden lg:block" viewBox="0 0 420 420" fill="none">
    <circle cx="210" cy="210" r="198" stroke="#1a6b3a" stroke-width="1.5"/>
    <circle cx="210" cy="210" r="148" stroke="#1a6b3a" stroke-width="1"/>
    <circle cx="210" cy="210" r="98" stroke="#c8922a" stroke-width="1.5"/>
    <circle cx="210" cy="210" r="48" stroke="#c8922a" stroke-width="2"/>
    <line x1="0" y1="210" x2="420" y2="210" stroke="#1a6b3a" stroke-width=".7"/>
    <line x1="210" y1="0" x2="210" y2="420" stroke="#1a6b3a" stroke-width=".7"/>
    <line x1="70" y1="70" x2="350" y2="350" stroke="#c8922a" stroke-width=".6"/>
    <line x1="350" y1="70" x2="70" y2="350" stroke="#c8922a" stroke-width=".6"/>
  </svg>
  <svg class="absolute left-[-50px] bottom-14 w-[220px] h-[220px] opacity-[0.045] pointer-events-none hidden lg:block" viewBox="0 0 220 220" fill="none">
    <circle cx="110" cy="110" r="100" stroke="#1a6b3a" stroke-width="1.5"/>
    <circle cx="110" cy="110" r="65" stroke="#c8922a" stroke-width="1"/>
    <circle cx="110" cy="110" r="30" stroke="#1a6b3a" stroke-width="1.5"/>
  </svg>

  <div class="relative z-10 max-w-3xl mx-auto px-4 sm:px-6 text-center py-14 sm:py-20">

    <!-- Badge -->
    <div class="inline-flex items-center gap-2 bg-forest-900/8 border border-forest-900/15 rounded-full px-4 py-1.5 mb-6 text-[0.72rem] font-bold text-forest-700 uppercase tracking-widest animate-fade-up">
      <span class="w-2 h-2 rounded-full bg-forest-600 animate-pulse2 inline-block"></span>
      Academic Portal · UAF Okara Campus
    </div>

    <!-- Headline -->
    <h1 class="font-playfair text-4xl sm:text-5xl lg:text-[4rem] font-black leading-[1.1] text-forest-900 mb-5 animate-fade-up-2">
      Your <em class="italic text-gold-500 not-italic">CGPA</em>,<br/>Calculated Instantly
    </h1>

    <!-- Sub -->
    <p class="text-base sm:text-lg text-forest-700/80 max-w-xl mx-auto mb-8 leading-relaxed animate-fade-up-3">
      The official CGPA Calculator for UAF Sub-Campus Depalpur, Okara. Enter your registration number and get your cumulative grade point average in seconds.
    </p>

    <!-- Search Card -->
    <div class="bg-white rounded-2xl shadow-card border border-forest-900/7 p-6 sm:p-8 max-w-xl mx-auto animate-fade-up-3">
      <h2 class="font-playfair text-xl sm:text-2xl font-bold text-forest-900 mb-1.5">CGPA Calculator</h2>
      <p class="text-sm text-forest-700/70 leading-relaxed mb-5">
        Calculate your cumulative grade point average with precision. Enter your registration number and get instant results.
      </p>

      <form id="searchForm" method="GET" action="{{ route('transcript.show') }}" class="flex flex-col sm:flex-row gap-3">
        <input
          id="regInput"
          name="registration_no"
          type="text"
          value="{{ old('registration_no') }}"
          placeholder="e.g. 2022-AG-4187"
          maxlength="32"
          autocomplete="off"
          spellcheck="false"
          class="flex-1 h-13 px-4 py-3.5 border border-gray-200 rounded-xl bg-gray-50 text-forest-900 text-sm font-medium placeholder-gray-400 outline-none focus:border-forest-700 focus:ring-2 focus:ring-forest-700/12 focus:bg-white transition-all tracking-wide uppercase"
        />
        <button
          type="submit"
          id="searchBtn"
          class="flex items-center justify-center gap-2 h-13 px-6 py-3.5 bg-dark-gradient text-white text-sm font-bold rounded-xl shadow-btn hover:shadow-btn-hover hover:-translate-y-0.5 active:translate-y-0 transition-all whitespace-nowrap"
        >
          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
          </svg>
          Search
        </button>
      </form>

      @if (!empty($searchError))
        <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 text-left">
          {{ $searchError }}
        </div>
      @endif

      <!-- Hint -->
      <div class="flex items-center gap-2 mt-3 text-[0.75rem] text-forest-700/60">
        <svg class="w-3.5 h-3.5 text-gold-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
        Format: <strong class="text-forest-700 mx-1">YEAR-DEPT-ROLLNO</strong> · Example: 2026-AG-4251
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════
     STATS STRIP
══════════════════════════════════════════ -->
<div class="bg-forest-900 py-9 px-4 sm:px-6 relative overflow-hidden">
  <div class="max-w-4xl mx-auto flex flex-wrap justify-around gap-6 relative z-10">
    <div class="text-center">
      <span class="font-playfair text-4xl font-black text-gold-400 block leading-none">40,000+</span>
      <span class="text-white/50 text-xs uppercase tracking-widest mt-1.5 block">Enrolled Students</span>
    </div>
    <div class="text-center">
      <span class="font-playfair text-4xl font-black text-gold-400 block leading-none">120+</span>
      <span class="text-white/50 text-xs uppercase tracking-widest mt-1.5 block">Academic Programs</span>
    </div>
    <div class="text-center">
      <span class="font-playfair text-4xl font-black text-gold-400 block leading-none">99.8%</span>
      <span class="text-white/50 text-xs uppercase tracking-widest mt-1.5 block">Data Accuracy</span>
    </div>
    <div class="text-center">
      <span class="font-playfair text-4xl font-black text-gold-400 block leading-none">1906</span>
      <span class="text-white/50 text-xs uppercase tracking-widest mt-1.5 block">Established</span>
    </div>
  </div>
</div>

<!-- ══════════════════════════════════════════
     CAMPUS GALLERY
══════════════════════════════════════════ -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20" id="gallery">
  <div class="text-center mb-10">
    <span class="inline-block bg-forest-900/8 text-forest-700 text-[0.7rem] font-bold uppercase tracking-widest px-4 py-1.5 rounded-full mb-3">Our Campuses</span>
    <h2 class="font-playfair text-3xl sm:text-4xl lg:text-[2.6rem] font-black text-forest-900 leading-tight">A Legacy Built in Brick &amp; Knowledge</h2>
    <p class="text-forest-700/70 text-sm sm:text-base mt-3 max-w-lg mx-auto leading-relaxed">From UAF's iconic clock tower in Faisalabad to the green gardens of our Okara campus — excellence at every location.</p>
  </div>

  <!-- Grid: 1 big + 2 below on desktop, all stacked on mobile -->
  <div class="grid grid-cols-1 md:grid-cols-2 gap-4 lg:gap-5">

    <!-- Big card spanning both columns -->
    <div class="md:col-span-2 relative rounded-2xl overflow-hidden shadow-card group h-64 sm:h-80 lg:h-96">
      <img src="/image/so main.png"
    onerror="this.src='https://web.uaf.edu.pk/Contents/AboutUAF/img/slide/bg3.jpg'"
    alt="UAF Main Campus Faisalabad Clock Tower"
    class="w-full h-full object-cover object-center transition-transform duration-500 group-hover:scale-105"
    loading="lazy"
  />
      <div class="absolute inset-0 bg-gradient-to-t from-forest-950/80 via-transparent to-transparent"></div>
      <span class="absolute top-4 left-4 bg-gold-500 text-forest-900 text-[0.65rem] font-bold uppercase tracking-wider px-3 py-1 rounded-full">Main Campus</span>
      <div class="absolute bottom-0 left-0 right-0 p-5 sm:p-7">
        <h3 class="font-playfair text-white text-xl sm:text-2xl font-bold leading-tight mb-1">Main Campus — Faisalabad</h3>
        <p class="text-white/65 text-sm">The iconic clock tower, symbol of UAF's legacy since 1906</p>
      </div>
    </div>

    <!-- Card 2 — uploaded img 1 -->
    <div class="relative rounded-2xl overflow-hidden shadow-card group h-56 sm:h-64">
      <img
        src="/image/uaf 2.jpg"
    alt="UAF Okara Campus Clock Tower Block"
        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
        loading="lazy"
      />
      <div class="absolute inset-0 bg-gradient-to-t from-forest-950/80 via-transparent to-transparent"></div>
      <span class="absolute top-4 left-4 bg-gold-500 text-forest-900 text-[0.65rem] font-bold uppercase tracking-wider px-3 py-1 rounded-full">Okara Campus</span>
      <div class="absolute bottom-0 left-0 right-0 p-4 sm:p-5">
        <h3 class="font-playfair text-white text-lg font-bold leading-tight mb-0.5">Clock Tower Block</h3>
        <p class="text-white/60 text-xs sm:text-sm">Signature entrance of UAF Sub-Campus Depalpur</p>
      </div>
    </div>

    <!-- Card 3 — uploaded img 2 -->
    <div class="relative rounded-2xl overflow-hidden shadow-card group h-56 sm:h-64">
      <img src="/image/uaf.jpg"
        alt="UAF SC Depalpur Okara Panoramic"
        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
        loading="lazy"
      />
      <div class="absolute inset-0 bg-gradient-to-t from-forest-950/80 via-transparent to-transparent"></div>
      <span class="absolute top-4 left-4 bg-gold-500 text-forest-900 text-[0.65rem] font-bold uppercase tracking-wider px-3 py-1 rounded-full">Okara Campus</span>
      <div class="absolute bottom-0 left-0 right-0 p-4 sm:p-5">
        <h3 class="font-playfair text-white text-lg font-bold leading-tight mb-0.5">UAF SC Depalpur, Okara</h3>
        <p class="text-white/60 text-xs sm:text-sm">Lush citrus gardens along the Lower Bari canal</p>
      </div>
    </div>

  </div>
</section>

<!-- ══════════════════════════════════════════
     FEATURES
══════════════════════════════════════════ -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16" id="features">
  <div class="text-center mb-10">
    <span class="inline-block bg-forest-900/8 text-forest-700 text-[0.7rem] font-bold uppercase tracking-widest px-4 py-1.5 rounded-full mb-3">Why Use This Tool</span>
    <h2 class="font-playfair text-3xl sm:text-4xl font-black text-forest-900 leading-tight">Everything you need,<br class="hidden sm:block"/> nothing you don&apos;t</h2>
    <p class="text-forest-700/70 text-sm sm:text-base mt-3 max-w-md mx-auto leading-relaxed">Built for UAF Okara students — fast, accurate, and always available on any device.</p>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">

    <div class="bg-white rounded-2xl border border-forest-900/7 shadow-card hover:shadow-card-hover hover:-translate-y-1 transition-all p-6">
      <div class="w-12 h-12 rounded-xl bg-forest-900/8 flex items-center justify-center text-2xl mb-4">⚡</div>
      <h3 class="font-semibold text-forest-900 text-base mb-1.5">Instant Results</h3>
      <p class="text-sm text-forest-700/65 leading-relaxed">Get your CGPA in under a second. No waiting, no loading screens — just your number, instantly.</p>
    </div>

    <div class="bg-white rounded-2xl border border-forest-900/7 shadow-card hover:shadow-card-hover hover:-translate-y-1 transition-all p-6">
      <div class="w-12 h-12 rounded-xl bg-gold-500/12 flex items-center justify-center text-2xl mb-4">🎯</div>
      <h3 class="font-semibold text-forest-900 text-base mb-1.5">UAF Official Grading</h3>
      <p class="text-sm text-forest-700/65 leading-relaxed">Uses UAF's official grading policy, ensuring results that match your official transcript precisely.</p>
    </div>

    <div class="bg-white rounded-2xl border border-forest-900/7 shadow-card hover:shadow-card-hover hover:-translate-y-1 transition-all p-6">
      <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center text-2xl mb-4">🔒</div>
      <h3 class="font-semibold text-forest-900 text-base mb-1.5">Secure &amp; Private</h3>
      <p class="text-sm text-forest-700/65 leading-relaxed">Your academic data is fetched securely. We never store or share your personal information.</p>
    </div>

    <div class="bg-white rounded-2xl border border-forest-900/7 shadow-card hover:shadow-card-hover hover:-translate-y-1 transition-all p-6">
      <div class="w-12 h-12 rounded-xl bg-forest-900/8 flex items-center justify-center text-2xl mb-4">📊</div>
      <h3 class="font-semibold text-forest-900 text-base mb-1.5">Semester Breakdown</h3>
      <p class="text-sm text-forest-700/65 leading-relaxed">View your GPA for each semester alongside your cumulative score for a full academic overview.</p>
    </div>

    <div class="bg-white rounded-2xl border border-forest-900/7 shadow-card hover:shadow-card-hover hover:-translate-y-1 transition-all p-6">
      <div class="w-12 h-12 rounded-xl bg-gold-500/12 flex items-center justify-center text-2xl mb-4">📱</div>
      <h3 class="font-semibold text-forest-900 text-base mb-1.5">Works on Any Device</h3>
      <p class="text-sm text-forest-700/65 leading-relaxed">Fully responsive — use it on your phone between lectures or on a desktop in the library.</p>
    </div>

    <div class="bg-white rounded-2xl border border-forest-900/7 shadow-card hover:shadow-card-hover hover:-translate-y-1 transition-all p-6">
      <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center text-2xl mb-4">🌾</div>
      <h3 class="font-semibold text-forest-900 text-base mb-1.5">All Departments</h3>
      <p class="text-sm text-forest-700/65 leading-relaxed">Agriculture, Sciences, Social Sciences — every faculty at UAF Okara Campus fully supported.</p>
    </div>

  </div>
</section>

<!-- ══════════════════════════════════════════
     HOW IT WORKS
══════════════════════════════════════════ -->
<section class="bg-gradient-to-br from-[#e8f2ec] to-[#f5f0e8] py-14 sm:py-20 px-4 sm:px-6" id="how">
  <div class="max-w-5xl mx-auto">
    <div class="text-center mb-10">
      <span class="inline-block bg-forest-900/8 text-forest-700 text-[0.7rem] font-bold uppercase tracking-widest px-4 py-1.5 rounded-full mb-3">Simple Process</span>
      <h2 class="font-playfair text-3xl sm:text-4xl font-black text-forest-900">Three steps to your CGPA</h2>
      <p class="text-forest-700/70 text-sm sm:text-base mt-3 max-w-md mx-auto leading-relaxed">No login required. No forms to fill. Just your registration number and one click.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 sm:gap-4 relative">
      <!-- connector lines (desktop only) -->
      <div class="hidden sm:block absolute top-8 left-[calc(33%+12px)] right-[calc(33%+12px)] h-0.5 bg-gold-500/30 z-0"></div>

      <div class="text-center relative z-10">
        <div class="w-[50px] h-[50px] rounded-full bg-forest-900 text-gold-400 font-playfair text-xl font-black flex items-center justify-center mx-auto mb-4 shadow-lg">1</div>
        <h3 class="font-bold text-forest-900 mb-2">Enter Reg. Number</h3>
        <p class="text-sm text-forest-700/65 leading-relaxed px-4 sm:px-0">Type your UAF Okara registration number in the format YEAR-DEPT-ROLLNO.</p>
      </div>

      <div class="text-center relative z-10">
        <div class="w-[50px] h-[50px] rounded-full bg-forest-900 text-gold-400 font-playfair text-xl font-black flex items-center justify-center mx-auto mb-4 shadow-lg">2</div>
        <h3 class="font-bold text-forest-900 mb-2">Click Search</h3>
        <p class="text-sm text-forest-700/65 leading-relaxed px-4 sm:px-0">Hit Search and our system instantly fetches your academic record from the UAF database.</p>
      </div>

      <div class="text-center relative z-10">
        <div class="w-[50px] h-[50px] rounded-full bg-forest-900 text-gold-400 font-playfair text-xl font-black flex items-center justify-center mx-auto mb-4 shadow-lg">3</div>
        <h3 class="font-bold text-forest-900 mb-2">View Your CGPA</h3>
        <p class="text-sm text-forest-700/65 leading-relaxed px-4 sm:px-0">Your CGPA, semester-wise GPAs, and credit hours summary displayed on screen instantly.</p>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════
     CTA BANNER
══════════════════════════════════════════ -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
  <div class="bg-dark-gradient rounded-3xl px-6 sm:px-10 py-10 sm:py-12 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6 relative overflow-hidden shadow-card">
    <!-- Decorative circle -->
    <div class="absolute -right-16 -top-16 w-60 h-60 rounded-full bg-gold-500/10 pointer-events-none"></div>
    <div class="absolute -right-8 -bottom-16 w-40 h-40 rounded-full bg-forest-700/30 pointer-events-none"></div>

    <div class="relative z-10">
      <h2 class="font-playfair text-2xl sm:text-3xl font-black text-white leading-tight mb-1.5">Ready to check your CGPA?</h2>
      <p class="text-white/60 text-sm sm:text-base">It takes less than 5 seconds. Your academic record, right at your fingertips.</p>
    </div>

    <div class="flex flex-col sm:flex-row gap-3 relative z-10 w-full sm:w-auto">
      <a href="#search" class="bg-gold-500 hover:bg-gold-400 text-forest-900 font-bold text-sm px-6 py-3 rounded-xl transition-all text-center whitespace-nowrap shadow-btn hover:shadow-btn-hover hover:-translate-y-0.5">
        Calculate Now →
      </a>
      <button class="border border-white/25 hover:border-white hover:bg-white/5 text-white font-semibold text-sm px-6 py-3 rounded-xl transition-all whitespace-nowrap">
        Download Transcript
      </button>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════
     FOOTER
══════════════════════════════════════════ -->
<footer class="bg-forest-900 border-t border-gold-500/20" id="contact">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-6">

    <!-- Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-10">

      <!-- Brand col -->
      <div class="sm:col-span-2 lg:col-span-1">
        <div class="w-13 h-13 w-12 h-12 rounded-full bg-gold-500 flex items-center justify-center font-playfair text-lg font-black text-forest-900 mb-4">UAF</div>
        <h3 class="font-playfair text-white text-sm font-bold leading-snug mb-2">University of Agriculture<br/>Faisalabad — Okara Campus</h3>
        <p class="text-white/40 text-xs leading-relaxed">UAF Sub-Campus Depalpur, Okara provides world-class agricultural education nestled amid lush citrus gardens.</p>
      </div>

      <!-- Quick Links -->
      <div>
        <h4 class="text-gold-400 text-[0.65rem] font-bold uppercase tracking-widest mb-4">Quick Links</h4>
        <ul class="space-y-2.5">
          <li><a href="#" class="text-white/45 hover:text-white/90 text-xs transition-colors">CGPA Calculator</a></li>
          <li><a href="#" class="text-white/45 hover:text-white/90 text-xs transition-colors">Course Registration</a></li>
          <li><a href="#" class="text-white/45 hover:text-white/90 text-xs transition-colors">Exam Schedule</a></li>
          <li><a href="#" class="text-white/45 hover:text-white/90 text-xs transition-colors">Fee Portal</a></li>
          <li><a href="#" class="text-white/45 hover:text-white/90 text-xs transition-colors">Library</a></li>
        </ul>
      </div>

      <!-- Academic -->
      <div>
        <h4 class="text-gold-400 text-[0.65rem] font-bold uppercase tracking-widest mb-4">Academic</h4>
        <ul class="space-y-2.5">
          <li><a href="#" class="text-white/45 hover:text-white/90 text-xs transition-colors">Departments</a></li>
          <li><a href="#" class="text-white/45 hover:text-white/90 text-xs transition-colors">Programs</a></li>
          <li><a href="#" class="text-white/45 hover:text-white/90 text-xs transition-colors">Grading Policy</a></li>
          <li><a href="#" class="text-white/45 hover:text-white/90 text-xs transition-colors">Academic Calendar</a></li>
          <li><a href="#" class="text-white/45 hover:text-white/90 text-xs transition-colors">Research</a></li>
        </ul>
      </div>

      <!-- Contact -->
      <div>
        <h4 class="text-gold-400 text-[0.65rem] font-bold uppercase tracking-widest mb-4">Contact</h4>
        <ul class="space-y-2.5">
          <li><span class="text-white/45 text-xs">UAF Sub-Campus Depalpur</span></li>
          <li><span class="text-white/45 text-xs">25/2-L Renala Khurd, Okara</span></li>
          <li><span class="text-white/45 text-xs">7km Okara–Lahore Road, Punjab</span></li>
          <li><a href="mailto:sc.depalpur@uaf.edu.pk" class="text-white/45 hover:text-white/90 text-xs transition-colors">sc.depalpur@uaf.edu.pk</a></li>
          <li><a href="tel:+923005091619" class="text-white/45 hover:text-white/90 text-xs transition-colors">+92 300 509 1619</a></li>
        </ul>
      </div>

    </div>

    <!-- Bottom bar -->
    <div class="border-t border-white/7 pt-5 flex flex-col sm:flex-row items-center justify-between gap-3">
      <p class="text-white/25 text-[0.7rem]">© 2026 University of Agriculture, Faisalabad — Okara Campus. All rights reserved.</p>
      <div class="flex gap-2">
        <a href="#" class="w-8 h-8 rounded-lg bg-white/6 hover:bg-gold-500 text-white/45 hover:text-forest-900 flex items-center justify-center text-[0.65rem] font-bold transition-all">f</a>
        <a href="#" class="w-8 h-8 rounded-lg bg-white/6 hover:bg-gold-500 text-white/45 hover:text-forest-900 flex items-center justify-center text-[0.65rem] font-bold transition-all">𝕏</a>
        <a href="#" class="w-8 h-8 rounded-lg bg-white/6 hover:bg-gold-500 text-white/45 hover:text-forest-900 flex items-center justify-center text-[0.65rem] font-bold transition-all">in</a>
        <a href="#" class="w-8 h-8 rounded-lg bg-white/6 hover:bg-gold-500 text-white/45 hover:text-forest-900 flex items-center justify-center text-[0.65rem] font-bold transition-all">▶</a>
      </div>
    </div>
  </div>
</footer>

<script>
document.getElementById("searchForm").addEventListener("submit", function (e) {
  const val = document.getElementById("regInput").value.trim();
  if (!val) {
    e.preventDefault();
    const inp = document.getElementById("regInput");
    inp.classList.add("border-red-400", "ring-2", "ring-red-400/20");
    inp.focus();
    setTimeout(() => inp.classList.remove("border-red-400", "ring-2", "ring-red-400/20"), 1800);
    return;
  }
  const btn = document.getElementById("searchBtn");
  btn.innerHTML = `<svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-.07-4"/></svg> Fetching…`;
  btn.disabled = true;
});

</script>
</html>
