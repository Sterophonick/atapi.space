<?php

$navContents = <<<EOF
    <ul>
        <li><a href="#p1">Introduction</a></li>
        <li><a href="#p2">Wine 12.0</a></li>
        <li><a href="#p3">RADV RT</a></li>
        <li><a href="#p4">SteamOS goes generic</a></li>
        <li><a href="#p5">Switch 2 Controllers</a></li>
        <li><a href="#p6">DuskLight</a></li>
    </ul>
EOF;

include $_SERVER['DOCUMENT_ROOT'] . '/includes/util.php';
echo constructPageHeader("Atapi's Domain! :: Blog :: The State of the Linux Desktop (2027 Edition)");

?>

<h2><img loading="lazy" style="vertical-align:middle" src="/assets/img/blog/icon.png"> The State of the Linux Desktop (2027 Edition)</h2>
<p>My precious little hacks, my precious.<br/></p><br/>
<p>
Dec 29, 2026<br/>
Category: Recap<br/>
</p>
<br />
<p id="p1">Hey again, sorry for basically no blogs most of this year, I came down with Peggle Fever.<br/><br/>

It's been really hard to come with things this time around, open source has been absolutely ravaged by LLM slop, and I'm gonna try my best to ensure that this one doesn't promote slop, but here's some things that I, <i>the influencer</i> was particularly excited by (or otherwise thought was notable) throughout this year, as a gamer, a KDE user, and an Arch user. 
</p>
<br/>

<h2 id="p2">Wine 12.0</h2>
<p>
    As usual, the annual Wine major release is coming up, with Proton eventually getting a rebase on this new version. Here's a few highlights (it's hard to find exhaustive lists):
</p>
<ul class="centeredList">
    <li>Syscall User Dispatch support for games that use the <code>SYSCALL</code> instruction</li>
    <li>DLL loading heuristics, prioritising overrides for things like ASI loaders</li>
    <li><a href="https://gitlab.winehq.org/wine/wine/-/merge_requests/12506">OpenGL swapchain image presentation</a> for CEF applications</li>
    <li>Improved <code>dmime</code> Performance support</li>
    <li>Improved Wayland support, still not quite stable yet</li>
    <li>The usual slew of bug fixes and new tests</li>
</ul>
<br/><br/>

<h2 id="p3">RADV ray-tracing improvements</h2>
<p>
    RADV, the AMD open-source Vulkan driver part of Mesa, has gotten some pretty sick Ray Tracing performance improvements. Two major PRs, one by <a href="https://gitlab.freedesktop.org/mesa/mesa/-/merge_requests/39139">Konstantin Seurer</a> and another by <a href="https://gitlab.freedesktop.org/mesa/mesa/-/merge_requests/39142">Natalie "pixelcluster" Vock</a>, yielded pretty wild speedups in games like <i>Layers of Fear</i> and <i>Silent Hill 2 (2024)</i>, per Phoronix.<br/>
    
    <img src="/assets/img/blog/penguin0127/radv-rt.png"><br/><br/>
    
    I don't have any (good) ray-tracing hardware, but if you like that sort of thing, whether you're a gamer or are creative, you're eating pretty good with those optimizations.
</p><br/>

<h2 id="p4">SteamOS goes generic</h2>
<p>
    As of this year, SteamOS is now officially greenlit to be installed on more PCs than just the Steam Deck and Steam Machine. You can make your own Steam Machine, and even use it with an NVIDIA GPU. NVIDIA support, powered by NVK, is still work-in-progress, but it's better than nothing and you can always report issues if you know how to.<br/><br/>
    
    SteamOS, as of writing, is on the 7.3 kernel, it has Plasma 6.8, an up-to-date Mesa, and is just generally much better to work with since you get all the fancy hardware support in newer Linux kernels and firwmares. My hope is that it going generic opens the avenue for more bug reporting and generally more support for hardware people actually use, for example ASUS laptops or motherboards. 
</p><br/>

<h2 id="p5">Nintendo Switch 2 controller driver</h2>
<p>
    endrift has returned once again to bring us some more contract work for Valve, this time in the form of upport for <a href="https://github.com/torvalds/linux/blob/master/drivers/hid/hid-nintendo-switch2-usb.c">Nintendo Switch 2 controllers</a>. At this very moment, they are only supported over USB, but the word on the street is that there is some background work done to add support for their weird Bluetooth behavior in BlueZ.<br/><br/>
    
    The Switch 2 Pro is a particularly nice controller, with an ultra-low-noise IMU/Compass combo and dampened sticks. SDL3 has been updated to accomodate the new bindings as well.
</p><br/>

<h2 id="p6">DuskLight</h2>
<p>
    <a href="https://github.com/TwilitRealm/dusklight">DuskLight</a> by TwilitRealm was released earlier this year as a clean-room AI-free decompiled source port of <i>The Legend of Zelda: Twilight Princess</i>, supporting motion aiming, mods, widescreen, uncapped framerates, and quality of life improvements.<br/>
    <img src="/assets/img/blog/penguin0127/dusklight.png"><br/><br/>
</p><br/>

<h2 id="p7">Minecraft's Vulkan renderer</h2>
<p>
    Mojang seemingly has been hard at work undoing much of the technical debt that has plagued Minecraft Java for the last couple of years now, requiring mods such as OptiFine or Sodium to work around, but their new Blaze3D framework has gotten finalized Vulkan support, enabled by default as of version 26.4. The old OpenGL renderer has been deprecated but I'm not certain of whether or not it will be removed, ideally it will stay so as to not screw over players who don't support Vulkan.<br/><br/>
    
    As for performance? No bullshit, this is genuinely the best performance I have ever seen out of Minecraft on any platform in the 15 or so years I have been playing. It still stutters and hitches on my machines when generating new chunks since it's a pretty computationally demanding process, but not only do you just get a good framerate boost, you also get more stable frametimes overall. With the render distance set to 12 chunks, I was consistently able to land over 140 FPS just exploring, though the framerate varies wildly. On Hypixel, I was nailing 200-300 frames per second. All on a Steam Deck OLED.<br/><br/>
    
    Of course, this isn't just the renderer. They've updated to using SDL3 as their backend for WSi, input, and platform integration, dropping the legacy GLFW library. Everything is more consistent across platforms now, and Linux players get full Wayland support as well.<br/><br/>
    
    Bravo.<br/>
    <img src="/assets/img/blog/penguin0127/minecraft_highfps.jpg"><br/><br/>
</p><br/>

<h2 id="p8">D7VK</h2>
<p>
    I touched on this one last time, but <a href="https://github.com/WinterSnowfall/d7vk">WinterSnowfall's D7VK</a> has become a wonderful project for improving compatibility for much, much older Windows titles that used Direct3D 7, 6, 5, and 3. I would highly recommend that you use this over WineD3D unless you can magically get dgVoodoo to work again (you won't).<br/>
    <img src="/assets/img/blog/penguin0127/d7vk.png"><br/><br/>
    
    There's a new sister project by CkNoSFeRaTU by the name of <a href="https://github.com/CkNoSFeRaTU/gxvk">GXVK</a> purporting to implement Glide. It's only version 0.1 at the moment, but I hope it becomes a better way than dgVoodoo or nGlide.<br/>
    <img src="/assets/img/blog/penguin0127/gxvk.png"><br/><br/>
</p>

<h2 id="p9">ANV Jay shader compiler</h2>
<p>
    When I still used an Intel machine, the drivers, Iris for OpenGL and ANV for Vulkan, were a massive pain in my butt. I only got around a third of the performance I would get on Windows, and driver bugs were constant. But that was several years ago, ANV seems to be pretty largely okay now, and has just gotten a new shader compiler by the name of Jay, courtesy of <a href="https://gitlab.freedesktop.org/mesa/mesa/-/merge_requests/40835">work done by Alyssa Rozenzweig</a>. Compiling shaders for modern Intel graphics chipsets should be much faster and moer efficient now. 
</p><br/>

<h2 id="p10">Marathon Recompiled</h2>
<p>
    Based on work done for Unleashed Recompiled, <i>Sonic the Hedgehog (2006)</i> has gotten much of the same treatment, with a new <a href="https://github.com/sonicnext-dev/marathonrecomp">PC port</a> created from the Xbox 360 release of the game, sporting many of the same improvements as Unleashed while still taking preservation seriously. It's still a buggy mess, but this should make it less of a pain to play overall. If you want to, for some reason. 
</p><br/>

<h2 id="p11">Steam Hardware</h2>
<p>
    The Steam Machine, Steam Frame, and Steam Controller have all released, with the Steam Frame yielding the most interesting new platform, being a self-enclosed VR headset that runs the ARM branch of SteamOS. Proton has gotten support for ARM64 with the power of FEX, and <i>Half-Life: Alyx</i> has gotten optimizations and ARM64 support just for the platform. The Steam Machine released to much more lukewarm reception, due to the entire consumer hardware space getting screwed by the DRAM cartels and their nonsensical contracts. The Steam Machine might be mid for gaming but I consider it a net benefit in aggregate, being a self-enclosed Linux gaming PC that can be used as a desktop if desired.<br/><br/>
    
    The Steam Controller catches my attention the most, being an all-in-one controller that takes all of the inputs of the Steam Deck and squishes them down to a standalone gamepad. Valve consistently iterates on each new hardware revision and the new controller is no exception, with redesigned back buttons, grip handles, and more powerful haptics. The only real asterisk that I would give is that they don't have the dampened sticks of the Switch 2 Pro. I don't particularly need a Steam Controller since the DualSense does everything I need, but more flexible input devices is always a good thing.
</p>

<?php echo printBlogSig(); echo constructPageFooter(); ?>
