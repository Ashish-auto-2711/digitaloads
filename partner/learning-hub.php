<?php
define('PAGE_TITLE', 'Learning Hub & Sales Playbooks');
require_once __DIR__ . '/header.php';

$guides = [
    // ─── GUIDE 1: PSYCHOLOGY ───────────────────────────────────────────────
    [
        'id'          => 'g-001',
        'category'    => '🧠 SALES PSYCHOLOGY',
        'icon'        => '🧠',
        'title'       => 'The Psychological Rules of High-Ticket Sales',
        'description' => 'Pattern Interrupt, Radical Honesty, Illusion of Control, Micro-Commitments, Empathy & Peer Positioning.',
        'badge'       => 'MINDSET',
        'content_hinglish' => '
            <h3 style="font-size:1rem;margin-bottom:0.8rem;">🧠 Psychological Rules (Hinglish)</h3>
            <p style="color:var(--text-muted);font-size:0.8rem;margin-bottom:1rem;">In rules se client ka defensive shield turant gir jata hai:</p>
            <div class="guide-card"><strong class="guide-label" style="color:var(--primary-accent);">1. Pattern Interrupt (Dimaag ka fuse udana)</strong><p>Log din mein 10 spam calls uthate hain. Unka dimaag auto-reject karta hai. Jab aap bolo <em>"Yeh ek cold call hai,"</em> unka pattern toot jata hai aur wo sunne lagte hain.</p></div>
            <div class="guide-card"><strong class="guide-label" style="color:var(--primary-accent);">2. Radical Honesty (Ekdum sach bolna)</strong><p>Jab aap direct bolo <em>"Main aapko kuch bechne ke liye call kar raha hu,"</em> prospect ka defensive shield gir jata hai. Wo sochte hain, <em>"Banda honest hai."</em></p></div>
            <div class="guide-card"><strong class="guide-label" style="color:var(--primary-accent);">3. Illusion of Control (Reactance Theory)</strong><p>Option dene par—<em>"Aap chaho toh phone cut kar sakte ho ya 30 seconds de sakte ho"</em>—unhe power feel hota hai aur wo phone cut nahi karte.</p></div>
            <div class="guide-card"><strong class="guide-label" style="color:var(--primary-accent);">4. Micro-Commitment (Chhoti haan bulwana)</strong><p>Seedha 15 minute ki meeting mat maango. Sirf "30 seconds" maango. 30 seconds itna chhota hai ki "No" bolne mein zyada mehnat lagti hai bajaye "Yes" ke.</p></div>
            <div class="guide-card"><strong class="guide-label" style="color:var(--primary-accent);">5. Empathy & Situational Awareness</strong><p>"Monday morning rush" ya "Friday burnout" bolne se aap ek asli insaan ban jate ho jo unki situation samajhta hai — AI robot nahi.</p></div>
            <div class="guide-card"><strong class="guide-label" style="color:var(--primary-accent);">6. Never Say Sir/Ma\'am (Peer-to-Peer Frame)</strong><p>Sir/Ma\'am bolte hi telemarketer alarm bajta hai. First name use karo: <em>"Hello Rahul, Saad here."</em> Client barabar wale consultant ki baat sunta hai, subordinate ki nahi.</p></div>
        ',
        'content_english' => '
            <h3 style="font-size:1rem;margin-bottom:0.8rem;">🧠 Psychological Rules (English)</h3>
            <div class="guide-card"><strong class="guide-label" style="color:var(--primary-accent);">1. Pattern Interrupt</strong><p>Saying <em>"This is completely a cold call"</em> shatters the prospect\'s automatic telemarketer hang-up routine and forces genuine attention.</p></div>
            <div class="guide-card"><strong class="guide-label" style="color:var(--primary-accent);">2. Radical Honesty</strong><p>Admitting <em>"I am calling to pitch you"</em> disarms the prospect because transparency is extremely rare in sales — it signals you are trustworthy.</p></div>
            <div class="guide-card"><strong class="guide-label" style="color:var(--primary-accent);">3. Illusion of Control (Reactance Theory)</strong><p>Offering the escape route: <em>"Feel free to hang up, or give me 30 seconds."</em> When they feel control, they choose NOT to hang up.</p></div>
            <div class="guide-card"><strong class="guide-label" style="color:var(--primary-accent);">4. Micro-Commitment</strong><p>Never ask for a meeting on the first call. Ask only for 30 seconds. The brain finds it easier to say "Yes" to 30 seconds than "No."</p></div>
            <div class="guide-card"><strong class="guide-label" style="color:var(--primary-accent);">5. Empathy & Situational Awareness</strong><p>Acknowledge their current context — "Monday morning rush" or "Friday wrap-up." This instantly humanizes you and differentiates from robotic scripts.</p></div>
            <div class="guide-card"><strong class="guide-label" style="color:var(--primary-accent);">6. Peer-to-Peer Frame (Never Say Sir/Ma\'am)</strong><p>Using "Sir/Ma\'am" positions you as subordinate. Prospects listen to consultants and peers — not subordinates. Always use their first name.</p></div>
        ',
        'content_hindi' => '
            <h3 style="font-size:1rem;margin-bottom:0.8rem;">🧠 मनोवैज्ञानिक नियम (शुद्ध हिंदी)</h3>
            <div class="guide-card"><strong class="guide-label" style="color:var(--primary-accent);">१. पैटर्न इंटरप्ट (Pattern Interrupt)</strong><p><em>"यह एक कोल्ड कॉल है"</em> कहने से ग्राहक का स्वचालित अस्वीकृति मोड टूट जाता है और वह ध्यान से सुनने लगता है।</p></div>
            <div class="guide-card"><strong class="guide-label" style="color:var(--primary-accent);">२. पूर्ण ईमानदारी (Radical Honesty)</strong><p>जब आप सीधे कहते हैं <em>"मैं आपको कुछ बेचने के लिए कॉल कर रहा हूँ,"</em> तो ग्राहक का रक्षात्मक आवरण गिर जाता है।</p></div>
            <div class="guide-card"><strong class="guide-label" style="color:var(--primary-accent);">३. नियंत्रण का भ्रम (Illusion of Control)</strong><p>विकल्प देने पर — <em>"आप चाहें तो फोन रख दें"</em> — उन्हें शक्ति महसूस होती है और वे फोन नहीं काटते।</p></div>
            <div class="guide-card"><strong class="guide-label" style="color:var(--primary-accent);">४. सूक्ष्म प्रतिबद्धता (Micro-Commitment)</strong><p>सीधे मीटिंग मत माँगें। सिर्फ "30 सेकंड" माँगें। इतने छोटे अनुरोध पर "न" कहना कठिन लगता है।</p></div>
            <div class="guide-card"><strong class="guide-label" style="color:var(--primary-accent);">५. समभाव (Peer-to-Peer Frame)</strong><p>हमेशा ग्राहक का पहला नाम लें। "सर/मैम" कहने से आप अधीनस्थ बन जाते हैं — विशेषज्ञ नहीं।</p></div>
        ',
    ],

    // ─── GUIDE 2: 60+ COLD CALL HOOKS ─────────────────────────────────────
    [
        'id'          => 'g-002',
        'category'    => '📞 COLD CALL HOOKS',
        'icon'        => '🔥',
        'title'       => '60+ Pattern Interrupt Cold Call Opening Hooks',
        'description' => 'Complete library of battle-tested hooks across 6 categories — Radical Honesty, Humor, Situational, Takeaway, Empathy, and Niche-Specific.',
        'badge'       => '60+ HOOKS',
        'content_hinglish' => '
            <h3 style="font-size:1rem;margin-bottom:0.8rem;">🔥 60+ Cold Call Hooks (Hinglish)</h3>
            <p style="color:var(--text-muted);font-size:0.79rem;margin-bottom:1rem;">⚠️ Tonality rule: Ekdum shaant aur aaraam-dayak aawaz mein bolo — zero desperation.</p>

            <p style="font-size:0.82rem;font-weight:700;margin:0.8rem 0 0.4rem;">🎯 Category 1: Radical Honesty & Hang-Up Permission</p>
            <div class="hook-box"><div class="hook-meta"><span>Hook #1</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hi [Name], yeh completely ek cold call hai. Aap chaho toh turant phone cut kar sakte ho, ya fir mujhe sirf 30 seconds de sakte ho yeh batane ke liye ki maine call kyun kiya?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #2</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"[Name], main honest rahunga, yeh ek cold call hai. Mujhe pata hai aapko aisi calls pasand nahi, aur mujhe karna pasand nahi. Kya mujhe 30 seconds mil sakte hain is se pehle ki aap mera number block karein?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #3</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hey [Name], this is a cold call. Kya aap abhi phone cut karna chahenge, ya main 30 seconds le kar apna pitch de doon?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #4</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Good morning [Name]. Main aapka time waste nahi karunga — yeh ek sales call hai. Kya main aapke 30 seconds le sakta hu, ya maine aapko bohot galat time par call kar diya hai?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #5</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hi [Name], [Your Name] here. Yeh ek cold call hai — kya aapke paas 30 seconds hain, ya aap chahte ho main phone rakh du?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #6</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"[Name]? Hey, happy [Day]. Main honest rahunga, yeh ek sales call hai. Do you have 30 seconds for me?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #7</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Good morning [Name]. Main janta hu aap mujhe nahi jaante. Yeh ek cold call hai. Can I just take 30 seconds to tell you why I called?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #8</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hi [Name], this is [Your Name]. Zyadatar log cold call sunte hi phone cut kar dete hain. Kya mere paas 30 seconds hain apna point rakhne ke liye?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #9</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"[Name], yeh ek sales call hai. Main aapse jhooth nahi bolunga ki main advice lene ke liye call kar raha hu. Kya aap mujhe 30 seconds denge?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #10</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hi [Name]. Yeh ek direct cold call hai. Mere paas ek specific reason hai aapko call karne ka. Can I take 30 seconds?"</div></div>

            <p style="font-size:0.82rem;font-weight:700;margin:1rem 0 0.4rem;">😂 Category 2: Pattern Interrupt & Humor</p>
            <div class="hook-box"><div class="hook-meta"><span>Hook #11</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hi [Name], mera naam [Your Name] hai. Aap mujhe bilkul nahi jaante, par kya aapke paas 30 seconds hain taaki main jaldi se bata saku ki maine aapka din kyun interrupt kiya?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #12</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"[Name]? Hey, sach batana, kya aapka dil kar raha hai ki is cold caller ka phone khidki se bahar phek do?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #13</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hi [Name], maine aapke liye ek bohot achi opening line soch ke rakhi thi, par main sach mein bhool gaya. Kya uski jagah main sirf 30 seconds le sakta hu?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #14</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"[Name], I promise main koi AI robot nahi hu, ek insaan hu jo cold call kar raha hai. Kya main 30 seconds le sakta hu yeh dekhne ke liye ki yeh call aapke liye relevant hai bhi ya nahi?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #15</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Good morning [Name]. Main apne paas exactly 30 seconds ka timer start kar raha hu. Agar main value na de pau, aap phone cut kar dena. Your time starts now. Ready?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #16</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hi [Name], [Your Name] this side. Kya main aapko ek lamba, boring sales pitch de du jo aap turant delete kar denge? (Laughs) Just kidding — can I take 30 seconds?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #17</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hi [Name], main bet laga sakta hu aapne pichle 1 ghante mein is se buri cold call nahi receive ki hogi. Kya mere paas 30 seconds hain isko theek karne ke liye?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #18</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"[Name], aapka din kaisa jaa raha hai is cold call ko receive karne se pehle tak?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #19</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Good afternoon [Name]. Yeh ek cold call hai. Do you have a second, ya aapka already mann kar raha hai apna phone khidki se bahar phek dene ka?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #20</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hey [Name], I know aapka dimaag abhi \'cut the call\' wala button dhoondh raha hai. Bas 30 seconds de dijiye."</div></div>

            <p style="font-size:0.82rem;font-weight:700;margin:1rem 0 0.4rem;">💫 Category 3: Hyper-Empathy & Situational</p>
            <div class="hook-box"><div class="hook-meta"><span>Hook #21</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hi [Name], mujhe pata hai yeh Monday morning ka rush hour chal raha hai aur main ek cold caller hu. Kya main exactly 30 seconds le sakta hu, aur fir aap wapas apni coffee pe jaa sakte hain?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #22</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hey [Name], Friday afternoon hai aur aap shayad apna week wrap up kar rahe honge. Yeh ek cold call hai. Mujhe 30 seconds dijiye aur main aapko aapke weekend par jaane dunga."</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #23</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hi [Name]. I hope main aapko Monday morning ke rush mein interrupt nahi kar raha? Do you have 30 seconds?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #24</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"[Name], tell me you are not heading out for lunch. Maine aapko galat time pe toh catch nahi kiya?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #25</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Good morning [Name]. I am sure aapke to-do list mein \'kisi cold caller se baat karna\' nahi likha hoga. Do you have 30 seconds?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #26</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hi [Name]. Mujhe aawaz se lag raha hai aap shayad drive kar rahe ho ya bahar ho. Safe hai 30 seconds baat karna, ya kal karu?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #27</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Good evening [Name]. Aap thake hue honge din bhar ke kaam se. Main bas 30 seconds lunga, uske baad you can relax. Is that fine?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #28</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hey [Name]. Middle of the week hai, I know aag lagi hogi business mein. Ek quick cold call hai, 30 seconds milenge?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #29</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"[Name], I know aapke paas waqt ki kami hai. Yeh ek cold call hai. Main timer laga raha hu, just 30 seconds. Can I?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #30</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hey [Name]. Aap shayad next meeting mein jump karne wale honge. Bas 30 seconds, and I\'ll let you go. Theek hai?"</div></div>

            <p style="font-size:0.82rem;font-weight:700;margin:1rem 0 0.4rem;">🚫 Category 4: Takeaway / Disqualifier Hooks</p>
            <div class="hook-box"><div class="hook-meta"><span>Hook #31</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hi [Name], yeh ek cold call hai. Mujhe honestly nahi pata ki jo main karta hu woh aapke liye kaam aayega ya nahi. Kya main 30 seconds le sakta hu yeh figure out karne ke liye?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #32</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hey [Name]. Main assume kar raha hu aap apni current growth se completely satisfied hain. Agar nahi, toh kya main 30 seconds le sakta hu?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #33</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"[Name]? [Your Name] this side. Yeh ek cold call hai. Agar aapko mera idea relevant na lage, toh aap mujhe turant mana kar dena. 30 seconds?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #34</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hi [Name]. Main generally tab tak call nahi karta jab tak main 100% sure na hu, par aapke case mein mujhe thoda doubt tha. Can I take 30 seconds?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #35</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Good morning [Name]. Ho sakta hai yeh call aapke liye completely useless ho. 30 seconds hain yeh figure out karne ke liye?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #36</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hey [Name]. Yeh cold call hai. Mujhe aapse abhi kuch nahi bechna, bas ek logic check karna hai. Do you have 30 seconds?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #37</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"[Name], main assume kar raha hu ki aapke paas already ek in-house team hogi jo aapki tech dekhti hai. Kya main 30 seconds le sakta hu ek different angle ke liye?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #38</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hi [Name]. Yeh ek cold call hai. Shayad aap hamare ideal client nahi hain, par main verify karna chahta tha. 30 seconds?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #39</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Good afternoon [Name]. Agar aapka system already completely automated hai, toh aap abhi phone cut kar sakte hain. Agar nahi, toh do I have 30 seconds?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #40</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hey [Name]. Main aapko force nahi karunga kuch bhi lene ke liye. Yeh cold call hai. Can I get 30 seconds to see if there\'s even a fit?"</div></div>

            <p style="font-size:0.82rem;font-weight:700;margin:1rem 0 0.4rem;">⚙️ Category 5: Niche-Specific (Website, Funnels & Automation)</p>
            <div class="hook-box"><div class="hook-meta"><span>Hook #41</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hi [Name], maine abhi aapka Facebook page dekha aur wahan se aapke leads aane ka process notice kiya. Yeh ek cold call hai. Can I take 30 seconds?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #42</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"[Name]? Hey, main aapki website ke lead generation system ko study kar raha tha. I have a quick question, 30 seconds milenge?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #43</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Good morning [Name]. Hum businesses ke manual tasks ko automate karte hain. Mujhe aapke setup mein ek cheez dikhi. Yeh ek cold call hai, do you have 30 seconds?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #44</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hi [Name]. Maine aapka recent Instagram/FB funnel dekha. Kuch gap lag raha tha wahan. Can I take 30 seconds to share what I found?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #45</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"[Name], hum local businesses ke liye 24/7 digital salesmen (websites) banate hain. Mujhe honestly nahi pata aapko zarurat hai ya nahi. 30 seconds hain figure out karne ke liye?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #46</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hi [Name], maine Google par aapka business search kiya, par mujhe aapka koi strong landing page nahi mila. Yeh cold call usi ke baare mein hai. 30 seconds?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #47</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Good afternoon [Name]. Main dekha aap physical store bohot solid run kar rahe hain, par digital side thodi missing hai. Can I take 30 seconds to explain?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #48</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hey [Name]. Yeh ek cold call hai regarding aapke business backend automation. Do you have 30 seconds ya timing theek nahi hai?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #49</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"[Name]? Hi. Mujhe nahi pata aap abhi kis tech tool par rely kar rahe ho leads ke liye. Yeh ek quick cold call hai, 30 seconds milenge?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #50</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hi [Name]. Mujhe aapke current offline setup mein ek \'leaky bucket\' (nuksan) dikha jahan se customers drop ho rahe hain. 30 seconds hain isko explain karne ke liye?"</div></div>

            <p style="font-size:0.82rem;font-weight:700;margin:1rem 0 0.4rem;">🕵️ Category 6: Curiosity & Direct Value</p>
            <div class="hook-box"><div class="hook-meta"><span>Hook #51</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hi [Name], [Your Name] here. Yeh ek cold call hai. Main batana chahta tha ki maine specifically aapka hi number kyun dhoondh kar nikala. 30 seconds milenge?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #52</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"[Name]? Hey. Maine abhi aapke industry ke baare mein ek report padhi thi aur aapka business dhyan mein aaya. Yeh cold call hai. 30 seconds?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #53</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Good morning [Name]. Main aapke paas ek aisa idea le kar aaya hu jo aapke competitors shayad miss kar rahe hain. Yeh cold call hai. Can I take 30 seconds?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #54</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hey [Name]. Yeh ek cold call hai. Main aapse ek single question puchna chahta hu aapke digital presence ke baare mein. 30 seconds milenge?"</div></div>
        ',
        'content_english' => '
            <h3 style="font-size:1rem;margin-bottom:0.8rem;">🔥 60+ Cold Call Hooks (English)</h3>
            <p style="color:var(--text-muted);font-size:0.79rem;margin-bottom:1rem;">⚠️ Tone rule: Sound calm, slow, and like you are calling a friend — zero desperation.</p>

            <p style="font-size:0.82rem;font-weight:700;margin:0.8rem 0 0.4rem;">🎯 Category 1: Radical Honesty</p>
            <div class="hook-box"><div class="hook-meta"><span>Hook #1</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hi [Name], this is completely a cold call. Feel free to hang up right now, or give me 30 seconds to explain why I called?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #2</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"[Name], I\'ll be honest — this is a cold call. I know you hate them, so do I. Can I get 30 seconds before you block me?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #3</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hi [Name], I\'m not going to pretend I\'m calling for advice. This is a sales call. Would you give me 30 seconds?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #4</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Good morning [Name]. Most people hang up at the word \'sales call.\' Can I get 30 seconds before you decide?"</div></div>

            <p style="font-size:0.82rem;font-weight:700;margin:1rem 0 0.4rem;">😂 Category 2: Humor & Pattern Interrupt</p>
            <div class="hook-box"><div class="hook-meta"><span>Hook #5</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hi [Name], I had a really great opening line prepared for you — and I completely forgot it. Can I just take 30 seconds instead?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #6</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"[Name], be honest — do you feel like throwing your phone out the window right now? Good. Can I take 30 seconds to make this worth it?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #7</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"I promise I\'m not an AI robot. I\'m a real human making a cold call. Can I get 30 seconds to prove this isn\'t a waste of your time?"</div></div>

            <p style="font-size:0.82rem;font-weight:700;margin:1rem 0 0.4rem;">💫 Category 3: Situational Empathy</p>
            <div class="hook-box"><div class="hook-meta"><span>Hook #8</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hi [Name], I know it\'s Monday morning rush and I\'m a cold caller. Can I take exactly 30 seconds, and then you can get back to your coffee?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #9</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hey [Name], it\'s Friday afternoon and you\'re probably wrapping up. This is a cold call. Give me 30 seconds and I\'ll let you get to your weekend."</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #10</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"[Name], tell me you\'re not heading out for lunch right now. Did I catch you at a bad time?"</div></div>

            <p style="font-size:0.82rem;font-weight:700;margin:1rem 0 0.4rem;">🚫 Category 4: Takeaway / Disqualifier</p>
            <div class="hook-box"><div class="hook-meta"><span>Hook #11</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hi [Name], honestly I don\'t know if what I do even applies to your business. Can I take 30 seconds to figure that out?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #12</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"I\'m assuming you\'re already completely satisfied with your current growth. If not — can I get 30 seconds?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #13</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"This call may be completely irrelevant to you. Can I take 30 seconds to find out?"</div></div>

            <p style="font-size:0.82rem;font-weight:700;margin:1rem 0 0.4rem;">⚙️ Category 5 & 6: Niche-Specific & Curiosity</p>
            <div class="hook-box"><div class="hook-meta"><span>Hook #14</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hi [Name], I looked at your business on Google and couldn\'t find a strong landing page. This cold call is about that. 30 seconds?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #15</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"I noticed a \'leaky bucket\' in your current customer flow where prospects are dropping off. Can I take 30 seconds to explain?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Hook #16</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"I have a specific idea that your competitors may be missing right now. This is a cold call. Can I take 30 seconds?"</div></div>
        ',
        'content_hindi' => '
            <h3 style="font-size:1rem;margin-bottom:0.8rem;">🔥 कोल्ड कॉल हुक्स (शुद्ध हिंदी)</h3>
            <p style="color:var(--text-muted);font-size:0.79rem;margin-bottom:1rem;">⚠️ टोनालिटी नियम: एकदम शांत और आराम से बोलें — कोई घबराहट नहीं।</p>
            <div class="hook-box"><div class="hook-meta"><span>हुक #१</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"नमस्ते [Name], यह पूरी तरह एक कोल्ड कॉल है। आप चाहें तो अभी फोन काट सकते हैं, या मुझे सिर्फ 30 सेकंड दे सकते हैं यह बताने के लिए कि मैंने कॉल क्यों की?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>हुक #२</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"[Name], मैं ईमानदार रहूँगा — यह एक सेल्स कॉल है। क्या मुझे 30 सेकंड मिल सकते हैं?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>हुक #३</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"[Name], मुझे ईमानदारी से नहीं पता कि जो मैं करता हूँ वह आपके काम आएगा या नहीं। क्या मैं 30 सेकंड ले सकता हूँ यह जानने के लिए?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>हुक #४</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"नमस्ते [Name]. मुझे पता है यह Monday morning की भागदौड़ है। क्या मैं ठीक 30 सेकंड ले सकता हूँ, और फिर आप अपनी कॉफी पर वापस जा सकते हैं?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>हुक #५</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"[Name], मैं मान रहा हूँ आप अपनी मौजूदा ग्रोथ से पूरी तरह संतुष्ट हैं। अगर नहीं, तो क्या मैं 30 सेकंड ले सकता हूँ?"</div></div>
        ',
    ],

    // ─── GUIDE 3: 30-SECOND PITCH AFTER HOOK ──────────────────────────────
    [
        'id'          => 'g-003',
        'category'    => '🎯 30-SECOND PITCH',
        'icon'        => '🎯',
        'title'       => 'The 30-Second Pitch: What to Say After the Hook',
        'description' => 'Validate ➔ Isolate ➔ Pivot framework + 4 pitch templates for website & automation services.',
        'badge'       => '4 TEMPLATES',
        'content_hinglish' => '
            <h3 style="font-size:1rem;margin-bottom:0.8rem;">🎯 30-Second Pitch Framework (Hinglish)</h3>
            <p style="color:var(--text-muted);font-size:0.79rem;margin-bottom:1rem;">Jab prospect bol de "Okay, batao" — toh yeh 3-step framework use karo:</p>

            <div class="guide-card">
                <strong class="guide-label" style="color:#e67e22;">Step 1: Validate (Ego Stroke)</strong>
                <p>Unki business ki genuine tareef karo. Ego boost hone par wo aur dhyan se sunte hain.</p>
            </div>
            <div class="guide-card">
                <strong class="guide-label" style="color:#c0392b;">Step 2: Isolate the Gap (Dard Dikhana)</strong>
                <p>Ek aisi problem point out karo jo unhe pata hai par unhone fix nahi ki. Personalization + Pain.</p>
            </div>
            <div class="guide-card">
                <strong class="guide-label" style="color:#27ae60;">Step 3: Low-Friction Ask (Chhota Commitment)</strong>
                <p>Meeting mat maango. Permission maango — "Kya main WhatsApp par ek 2-minute audit video bhej du?"</p>
            </div>

            <p style="font-size:0.82rem;font-weight:700;margin:1rem 0 0.4rem;">📋 Template 1: The "Digital Shift" Pivot</p>
            <div class="hook-box"><div class="hook-meta"><span>Template 1</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Awesome. So [Name], hum ek tech company hain jo specially offline small businesses ko completely digitally shift karne mein help karti hai — websites aur automation set up karte hain jinki abhi tak internet par koi footprint nahi hai. Mujhe honestly nahi pata aap log is direction mein soch rahe ho ya nahi, par main bas check karna chahta tha — kya aap log apni sales aur growth ko online expand karne ka plan kar rahe ho, ya abhi apne current offline setup se 100% happy ho?"</div></div>

            <p style="font-size:0.82rem;font-weight:700;margin:0.8rem 0 0.4rem;">📋 Template 2: The "Competitor Gap" Angle</p>
            <div class="hook-box"><div class="hook-meta"><span>Template 2</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Great. [Name], maine aapke business ke baare mein dekha. Physically aap log bohot solid kaam kar rahe ho. Par humne notice kiya ki aapka abhi tak koi solid website ya automated online system nahi hai jahan se log direct order/book kar sakein. Hum exactly yahi online growth infrastructure banate hain small businesses ke liye. Main bas yeh janna chahta tha — kya online na aana aapka ek conscious decision tha, ya is this something jo aap future mein fix karna chahte ho?"</div></div>

            <p style="font-size:0.82rem;font-weight:700;margin:0.8rem 0 0.4rem;">📋 Template 3: The "Automation & Time-Saving" Pitch</p>
            <div class="hook-box"><div class="hook-meta"><span>Template 3</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Thank you. [Name], hum ek agency hain jo small businesses ke liye high-converting websites aur backend automation build karti hai. Humara main focus yeh hota hai ki business ka manual kaam kam ho aur online system unke liye 24/7 leads generate kare. Main bas randomly reach out kar raha tha yeh dekhne ke liye — are you guys currently looking for a way to automate your online sales, ya aap log abhi manual growth se puri tarah satisfied hain?"</div></div>

            <p style="font-size:0.82rem;font-weight:700;margin:0.8rem 0 0.4rem;">📋 Template 4: The "Just Checking In" (Extra Casual)</p>
            <div class="hook-box"><div class="hook-meta"><span>Template 4</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Awesome. So [Name], humara kaam bohot simple hai. Hum un local aur small businesses ke liye websites aur digital automation banate hain jo abhi tak puri tarah offline operate kar rahe hain. Is point par main aapko kuch bech nahi raha. Main bas call kar raha tha yeh figure out karne ke liye ki kya is saal aapka focus apne business ko digitize karne par hai, ya this is totally off your radar right now?"</div></div>

            <div class="guide-card" style="background:rgba(39,174,96,0.08);border-color:#27ae60;">
                <strong class="guide-label" style="color:#27ae60;">🚀 Golden Advice</strong>
                <p>Is 30-second window mein website bechna mat karo. Sirf CURIOSITY jagao aur ek 15-minute Discovery Meeting book karo. Pitch ko itna naturally bolo ki unhe lage hi na ki koi pitch chal rahi hai.</p>
            </div>
        ',
        'content_english' => '
            <h3 style="font-size:1rem;margin-bottom:0.8rem;">🎯 The 30-Second Pitch (English)</h3>
            <p style="color:var(--text-muted);font-size:0.79rem;margin-bottom:1rem;">Once they say "Okay, go ahead" — use Validate ➔ Isolate ➔ Pivot:</p>
            <div class="guide-card"><strong class="guide-label" style="color:#e67e22;">Validate</strong><p>Compliment their business genuinely. Ego boost makes them more receptive.</p></div>
            <div class="guide-card"><strong class="guide-label" style="color:#c0392b;">Isolate the Gap</strong><p>Point out a problem they know about but haven\'t fixed. This creates felt pain that motivates action.</p></div>
            <div class="guide-card"><strong class="guide-label" style="color:#27ae60;">Low-Friction Ask</strong><p>Never ask for a meeting. Ask only for permission to send a 2-minute audit video on WhatsApp.</p></div>
            <div class="hook-box"><div class="hook-meta"><span>Template</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Awesome. [Name], we\'re a tech company that specializes in helping offline small businesses shift digitally — we build websites and automation systems for businesses with no internet footprint yet. Honestly I don\'t know if this applies to you, but I wanted to check — are you guys currently looking to expand your sales online, or are you completely satisfied with your current offline setup?"</div></div>
            <div class="guide-card" style="background:rgba(39,174,96,0.08);border-color:#27ae60;"><strong class="guide-label" style="color:#27ae60;">🚀 Key Rule</strong><p>Your ONLY goal in this 30-second window is to spark curiosity and book a 15-minute Discovery Call — not to sell. Speak like you\'re sharing a casual suggestion with a business partner.</p></div>
        ',
        'content_hindi' => '
            <h3 style="font-size:1rem;margin-bottom:0.8rem;">🎯 30-सेकंड पिच (हिंदी)</h3>
            <div class="guide-card"><strong class="guide-label" style="color:#e67e22;">सत्यापन (Validate)</strong><p>उनके व्यवसाय की सच्ची तारीफ करें। अहंकार को सहलाने से वे ज़्यादा ध्यान देते हैं।</p></div>
            <div class="guide-card"><strong class="guide-label" style="color:#c0392b;">अंतर पहचानें (Isolate Gap)</strong><p>एक ऐसी समस्या बताएं जो उन्हें पता है लेकिन उन्होंने ठीक नहीं की — यही दर्द उन्हें आगे बढ़ने पर मजबूर करता है।</p></div>
            <div class="guide-card"><strong class="guide-label" style="color:#27ae60;">छोटी सहमति (Low-Friction Ask)</strong><p>मीटिंग मत माँगें। WhatsApp पर 2-मिनट का ऑडिट वीडियो भेजने की अनुमति माँगें।</p></div>
        ',
    ],

    // ─── GUIDE 4: WHATSAPP SCRIPTS ─────────────────────────────────────────
    [
        'id'          => 'g-004',
        'category'    => '📱 WHATSAPP SCRIPTS',
        'icon'        => '📱',
        'title'       => '5 High-Converting WhatsApp & Outreach Scripts',
        'description' => 'Radical Honesty Text, Permission-to-Close-File, Anti-Pitch Casual, Competitor Angle, and Direct Playful templates.',
        'badge'       => '5 SCRIPTS',
        'content_hinglish' => '
            <h3 style="font-size:1rem;margin-bottom:0.8rem;">📱 WhatsApp Scripts (Hinglish)</h3>
            <p style="color:var(--text-muted);font-size:0.79rem;margin-bottom:1rem;">Yeh scripts itni casual hain ki prospect ko lagega koi asli insaan ne manually type kiya hai.</p>

            <p style="font-size:0.82rem;font-weight:700;margin:0.8rem 0 0.4rem;">Template 1: The "Radical Honesty" Text</p>
            <div class="hook-box"><div class="hook-meta"><span>Script 1</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hi [Name], main totally out of the blue message kar raha hu. Main [Your Name] hu, [Your Company] se. Maine aapka [Business Name] dekha aur sach kahu toh aapka kaam solid hai. Lekin ek choti si problem notice ki jo aapke daily leads drop kar rahi hai. Agar aap open ho, toh kya main yahan ek 2-minute ka quick voice note/video bhej du explain karne ke liye? Agar nahi, toh main aapko dobara disturb nahi karunga. Let me know!"</div></div>

            <p style="font-size:0.82rem;font-weight:700;margin:0.8rem 0 0.4rem;">Template 2: The "Permission to Close File" (Saad\'s Signature)</p>
            <div class="hook-box"><div class="hook-meta"><span>Script 2</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hey [Name], janta hu aap apne business mein super busy honge. Quick intro: Hum [Your Niche] mein help karte hain. Honestly nahi pata if you guys even need this right now. Maine aapke page ke liye ek choti si custom strategy banayi thi. Should I send the link here, ya main is file ko close kar du aur kisi aur ko de du?"</div></div>

            <p style="font-size:0.82rem;font-weight:700;margin:0.8rem 0 0.4rem;">Template 3: The "Anti-Pitch" Casual Message</p>
            <div class="hook-box"><div class="hook-meta"><span>Script 3</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"[Name] - aapke Instagram/Website par ek glitch (ya gap) dikha aaj morning mein. Product amazing hai par log wahan se drop ho rahe honge. Main ek agency chalata hu par abhi kuch bech nahi raha. Kya aap usko fix karne ka tareeqa dekhna chahoge? Ek short video bhej sakta hu agar aap free ho toh."</div></div>

            <p style="font-size:0.82rem;font-weight:700;margin:0.8rem 0 0.4rem;">Template 4: The "Competitor Angle"</p>
            <div class="hook-box"><div class="hook-meta"><span>Script 4</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hi [Name], this is a cold message. Maine abhi aapke niche mein kuch businesses ki case study ki thi aur aapka [Business Name] bhi list mein tha. Aapka design/product aapke competitors se bohot better hai, par aapki digital presence unse piche reh rahi hai. Maine 3 aisi cheezein figure out ki hain jo wo kar rahe hain aur aap nahi. Do you want me to share that quick report with you? Zero cost, zero pressure."</div></div>

            <p style="font-size:0.82rem;font-weight:700;margin:0.8rem 0 0.4rem;">Template 5: The "Direct & Playful" Hook</p>
            <div class="hook-box"><div class="hook-meta"><span>Script 5</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hey [Name], kya main aapko ek lamba, boring aur copy-pasted sales pitch bhej du jo aap turant delete kar denge? Just kidding. 😂 Main [Your Name] hu. Mujhe aapke [Business Name] ke liye ek solid idea aaya tha jisse aapki [specific result, e.g., leads 2x ho sakti hain]. Kya main ek quick 1-minute ka voice note drop kar sakta hu? Agar bekaar lage toh aap block kar dena."</div></div>

            <div class="guide-card" style="background:rgba(52,183,241,0.08);border-color:#34B7F1;">
                <strong class="guide-label" style="color:#34B7F1;">📱 WhatsApp Golden Rules</strong>
                <p><strong>No "Respected Sir/Madam"</strong> — sirf first name.<br><strong>Grammar mistakes chalti hain</strong> — casual Hinglish proves you\'re human, not a bot.<br><strong>Permission-first</strong> — pehle message mein link/PDF mat attach karo, pehle permission maango.<br><strong>Walk away professionally</strong> — "No" aane par: "No problem [Name], wishing you the best!"</p>
            </div>
        ',
        'content_english' => '
            <h3 style="font-size:1rem;margin-bottom:0.8rem;">📱 WhatsApp Scripts (English)</h3>
            <div class="hook-box"><div class="hook-meta"><span>Script 1: Radical Honesty</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hi [Name], totally out of the blue message here. I\'m [Your Name] from [Your Company]. I looked at [Business Name] and honestly your work is solid. But I noticed one small issue that\'s dropping your daily leads. If you\'re open to it, can I send you a 2-minute quick voice note/video explaining it? If not, I won\'t bother you again. Let me know!"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Script 2: Permission to Close File</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hey [Name], I know you\'re super busy running your business. Quick intro: We help with [Your Niche]. Honestly I don\'t know if you even need this right now. I put together a small custom strategy for your page. Should I send the link here, or should I close your file and give the slot to someone else?"</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Script 3: Anti-Pitch Casual</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"[Name] - noticed a glitch in your Instagram/Website this morning. Product is amazing but people are probably dropping off there. I run an agency but I\'m not trying to sell you anything right now. Would you want to see how to fix it? I can send a short video if you\'re free."</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Script 4: Competitor Angle</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hi [Name], cold message here. I just did a case study of businesses in your niche and [Business Name] was on the list. Your design/product is far better than your competitors, but your digital presence is lagging behind. I\'ve identified 3 things they\'re doing that you\'re not. Want me to share that quick report? Zero cost, zero pressure."</div></div>
            <div class="hook-box"><div class="hook-meta"><span>Script 5: Direct & Playful</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"Hey [Name], want me to send you a long, boring copy-pasted sales pitch you\'ll immediately delete? Just kidding 😂 I\'m [Your Name]. I had a solid idea for [Business Name] that could [specific result, e.g., 2x your leads]. Can I drop a quick 1-minute voice note? If it\'s useless, feel free to block me."</div></div>
        ',
        'content_hindi' => '
            <h3 style="font-size:1rem;margin-bottom:0.8rem;">📱 WhatsApp स्क्रिप्ट (हिंदी)</h3>
            <div class="hook-box"><div class="hook-meta"><span>स्क्रिप्ट १</span><button type="button" onclick="copyHook(this)" class="copy-btn">📋 Copy</button></div><div class="copyable-text">"नमस्ते [Name], मैं बिल्कुल अचानक मैसेज कर रहा हूँ। मैं [Your Name] हूँ, [Company] से। मैंने आपका [Business Name] देखा और सच कहूँ तो आपका काम बहुत अच्छा है। लेकिन एक छोटी समस्या नज़र आई जो आपके दैनिक लीड्स कम कर रही है। अगर आप खुले हैं, तो क्या मैं यहाँ एक 2-मिनट का वीडियो भेज सकता हूँ? अगर नहीं, तो मैं दोबारा परेशान नहीं करूँगा।"</div></div>
            <div class="guide-card" style="background:rgba(52,183,241,0.08);border-color:#34B7F1;"><strong class="guide-label" style="color:#34B7F1;">📱 WhatsApp के सुनहरे नियम</strong><p>"आदरणीय सर/मैम" कभी मत लिखें। हमेशा पहले नाम से पुकारें। पहले संदेश में लिंक/PDF मत भेजें — पहले अनुमति माँगें।</p></div>
        ',
    ],

    // ─── GUIDE 5: OBJECTION HANDLING ───────────────────────────────────────
    [
        'id'          => 'g-005',
        'category'    => '🛡️ OBJECTION HANDLING',
        'icon'        => '🛡️',
        'title'       => 'The Ultimate 20+ Objection Handling Playbook',
        'description' => 'NLP-based responses for every brush-off, competitor claim, pricing objection, and stalling tactic.',
        'badge'       => '20+ OBJECTIONS',
        'content_hinglish' => '
            <h3 style="font-size:1rem;margin-bottom:0.8rem;">🛡️ Objection Handling (Hinglish)</h3>
            <p style="color:var(--text-muted);font-size:0.79rem;margin-bottom:1rem;">Har objection ek opportunity hai. Aikido strategy: unki energy ko absorb karo, argue mat karo.</p>

            <p style="font-size:0.82rem;font-weight:700;margin:0.8rem 0 0.4rem;">Category 1: Brush-Offs (Bhagane ke Tarike)</p>
            <div class="guide-card"><strong class="guide-label" style="color:#c0392b;">1. "Mujhe ek email bhej do."</strong><p><em>Reply:</em> "100% main abhi bhej deta hu. Bas ek chhoti si cheez—hamara portfolio thoda confusing ho sakta hai kyunki humne bohot alag-alag industries mein kaam kiya hai. Kya main aapka 2 minute le sakta hu yeh samajhne ke liye ki aapka main goal kya hai? Taaki main sirf wahi email bheju jo aapke kaam ka ho, aapka inbox spam na karu."<br><small style="color:var(--text-muted);">🧠 Conditional Agreement — haan bola par ek chhota friction daala.</small></p></div>
            <div class="guide-card"><strong class="guide-label" style="color:#c0392b;">2. "Main abhi busy hu / Meeting mein jaa raha hu."</strong><p><em>Reply:</em> "Oh, completely my bad! Main [Your Company] se hu aur sirf ek quick question tha. Kya main aapko kal isi time call kar lu, ya main aapko WhatsApp par ek chhota sa voice note chhod du jise aap free hokar sun lein?"<br><small style="color:var(--text-muted);">🧠 Empathy & Channel Shifting — respect dikhayi, WhatsApp micro-commitment le liya.</small></p></div>
            <div class="guide-card"><strong class="guide-label" style="color:#c0392b;">3. "Mujhe cold calls bilkul pasand nahi hain."</strong><p><em>Reply:</em> "Honestly [Name], mujhe bhi cold calls karna bilkul pasand nahi hai. Lekin maine aapka [Business Name] dekha aur mujhe ek aisi cheez dikhi jisse aapke leads badh sakte hain. Agar main 30 seconds mein value na de pau, toh aap turant phone cut kar dena. Fair?"<br><small style="color:var(--text-muted);">🧠 Radical Honesty — unke gusse se agree kiya, gussa shant ho gaya.</small></p></div>
            <div class="guide-card"><strong class="guide-label" style="color:#c0392b;">4. "Main drive kar raha hu."</strong><p><em>Reply:</em> "Oh sorry, please focus on the road! Kya main aapko 2 ghante baad call karu ya kal subah better rahega?"<br><small style="color:var(--text-muted);">🧠 Safety first. A/B option se time lock karo.</small></p></div>

            <p style="font-size:0.82rem;font-weight:700;margin:1rem 0 0.4rem;">Category 2: Competitor & "We don\'t need it"</p>
            <div class="guide-card"><strong class="guide-label" style="color:#e67e22;">5. "Hamari already ek In-House team hai."</strong><p><em>Reply:</em> "That\'s awesome! Mostly jin successful companies se hum baat karte hain unki in-house team hoti hi hai. Hum unhe replace karne ke liye nahi, balki ek \'Think-Tank\' ki tarah additionally support karne ke liye aate hain. Kya aapko lagta hai aapki team ek fresh, external perspective ke liye open hogi?"<br><small style="color:var(--text-muted);">🧠 Threat Removal — team ki tareef ki, dushman nahi helper ho.</small></p></div>
            <div class="guide-card"><strong class="guide-label" style="color:#e67e22;">6. "Hum already ek marketing agency ke sath kaam kar rahe hain."</strong><p><em>Reply:</em> "That\'s great — matlab aap already growth par focus kar rahe ho. Out of curiosity, kya aap unke results se 100% happy hain, ya kuch aisi cheezein hain jo aap chahte ho ki wo thoda better karein?"<br><small style="color:var(--text-muted);">🧠 The Gap Strategy — koi bhi agency perfect nahi hoti.</small></p></div>
            <div class="guide-card"><strong class="guide-label" style="color:#e67e22;">7. "Humein abhi kisi help ki zarurat nahi hai."</strong><p><em>Reply:</em> "Glad to hear that [Name]! Jab sab kuch acha chal raha hota hai, wahi best time hota hai next level plan karne ka. Kya main aapko WhatsApp par ek chhota sa FOC audit bhej sakta hu bina kisi commitment ke?"<br><small style="color:var(--text-muted);">🧠 Risk Reversal — FOC offer se Reciprocity activate karo.</small></p></div>
            <div class="guide-card"><strong class="guide-label" style="color:#e67e22;">8. "Tum baakiyon se alag kaise ho?"</strong><p><em>Reply:</em> "To be very frank [Name], mujhe abhi nahi pata ki main aapke liye alag hu ya nahi. Mujhe pehle aapke business ko deep dive karna padega. Hum results-based company hain. Kya main aapke paas 15 minute ka time le sakta hu yeh figure out karne ke liye?"<br><small style="color:var(--text-muted);">🧠 Socratic Honesty — doctor ki tarah pehle diagnose karo.</small></p></div>

            <p style="font-size:0.82rem;font-weight:700;margin:1rem 0 0.4rem;">Category 3: Trust & Relevance</p>
            <div class="guide-card"><strong class="guide-label" style="color:#2980b9;">9. "Tumhe mera number kahan se mila?"</strong><p><em>Reply:</em> "(Slight laugh) Honestly sir, maine internet par search kiya tha \'Best [Niche] in [City]\' aur aapka naam aaya. Maine ek data software use kiya. Thoda direct ho gaya, I know. Is this a bad time?"<br><small style="color:var(--text-muted);">🧠 Total Honesty + Ego Stroke — naam search mein aaya (unhe khushi), sach bol diya.</small></p></div>
            <div class="guide-card"><strong class="guide-label" style="color:#2980b9;">10. "Tum log ho kaun aur kya karte ho?"</strong><p><em>Reply:</em> "Mera naam [Your Name] hai. Hum directly business owners ki help karte hain [Specific Result]. Par honestly, main bas yeh check kar raha tha ki kya aap log aane wale quarter mein expansion dekh rahe ho, ya abhi jaisa chal raha hai waisa hi theek hai?"<br><small style="color:var(--text-muted);">🧠 Disqualifying Frame — koi nahi bolta "mujhe grow nahi karna."</small></p></div>
            <div class="guide-card"><strong class="guide-label" style="color:#2980b9;">11. "Is this a sales call?"</strong><p><em>Reply:</em> "100% yes, yeh ek sales call hai. Lekin main aapse abhi kuch kharidne ko nahi kahunga. Main bas 30 seconds chahta hu yeh batane ke liye ki maine aapko hi call kyun kiya. Can I?"<br><small style="color:var(--text-muted);">🧠 Pattern Interrupt — haan bolkar unka weapon unhi se chheen liya.</small></p></div>
            <div class="guide-card"><strong class="guide-label" style="color:#2980b9;">12. "Main right person nahi hu iske liye."</strong><p><em>Reply:</em> "My apologies, shayad mera data galat tha. Kya aap mujhe thoda guide kar sakte hain ki is decision ke liye mujhe kis se connect karna chahiye? Unka naam ya email mil sakta hai?"<br><small style="color:var(--text-muted);">🧠 Galti man lo aur gatekeeper ko ally bana lo.</small></p></div>

            <p style="font-size:0.82rem;font-weight:700;margin:1rem 0 0.4rem;">Category 4: Pricing & Budget</p>
            <div class="guide-card"><strong class="guide-label" style="color:#8e44ad;">13. "Hamara abhi budget nahi hai."</strong><p><em>Reply:</em> "I completely understand. Lekin hamara goal abhi aapse paise lena nahi hai. Mera goal aapke sath ek relationship build karna hai. Kya hum next week 10 minute baat kar sakte hain taaki jab 3-6 mahine baad aapke paas budget ho, toh aapko pata ho ki hum kya value laa sakte hain?"<br><small style="color:var(--text-muted);">🧠 Future Pacing — budget objection par piche mat hato.</small></p></div>
            <div class="guide-card"><strong class="guide-label" style="color:#8e44ad;">14. "Tumhara price kya hai? Seedha batao."</strong><p><em>Reply:</em> "Main ek number hawa mein nahi phekna chahta [Name]. Yeh bilkul waisa hoga jaise bina check-up ke doctor dawai de de. Humari pricing aapke exact goal par depend karti hai. Kya hum pehle ek 10-minute ka quick audit call kar lein taaki main exact ROI aur cost bata saku?"<br><small style="color:var(--text-muted);">🧠 Professional boundary — phone par kabhi price mat batao.</small></p></div>
            <div class="guide-card"><strong class="guide-label" style="color:#8e44ad;">15. "Yeh toh bohot expensive hai."</strong><p><em>Reply:</em> "Main samajh sakta hu yeh thoda high lag raha hoga. Par [Name], aap yeh service kis reason se lena chahte the? Kya hume abhi ek quick patch chahiye, ya aap ek long-term asset build karna chahte ho jisse aapka monthly marketing budget actually kam ho jaye?"<br><small style="color:var(--text-muted);">🧠 Socratic Questioning — unhe unki hi problem yaad dilao.</small></p></div>

            <p style="font-size:0.82rem;font-weight:700;margin:1rem 0 0.4rem;">Category 5: Stalling (Baad Mein Dekhenge)</p>
            <div class="guide-card"><strong class="guide-label" style="color:#16a085;">16. "Mujhe abhi time nahi hai, next month call karna."</strong><p><em>Reply:</em> "Done. Main exact 30 days baad aapko call karunga. Waise, just to stay memorable — aapko coffee zyada pasand hai ya tea? Main next month meeting mein wahi le kar aaunga."<br><small style="color:var(--text-muted);">🧠 Identity Anchor — personal interest hook bana lo taaki next month ajnabi na raho.</small></p></div>
            <div class="guide-card"><strong class="guide-label" style="color:#16a085;">17. "Mujhe apne partner/boss se discuss karna padega."</strong><p><em>Reply:</em> "100%. Main aapko ek choti si custom summary file WhatsApp kar deta hu. Jab aap unse baat karein, toh wo file aapki help karegi. Main aapko Tuesday follow-up kar lu?"<br><small style="color:var(--text-muted);">🧠 Arming the Champion — unhe tool do taaki wo apne boss ko sell kar sakein.</small></p></div>
            <div class="guide-card"><strong class="guide-label" style="color:#16a085;">18. "Humein abhi zarurat nahi hai."</strong><p><em>Reply:</em> "Fair enough! Main aapki file close kar raha hu. Bas out of curiosity, kya abhi aap kisi aur priority par focus kar rahe hain?"<br><small style="color:var(--text-muted);">🧠 File Close se FOMO trigger hota hai.</small></p></div>
            <div class="guide-card"><strong class="guide-label" style="color:#16a085;">19. "Tumhari company ka naam maine kabhi nahi suna."</strong><p><em>Reply:</em> "Exactly! Aur wahi hamara advantage hai. Hum pichle kuch saal se completely background mein reh kar top brands ke liye kaam kar rahe the. Ab hum specifically [Their Niche] mein expand kar rahe hain. Isliye aapne nahi suna. Can I show you what we\'ve built secretly?"<br><small style="color:var(--text-muted);">🧠 Negative flip — "Secret weapon" wali vibe create karo.</small></p></div>
            <div class="guide-card"><strong class="guide-label" style="color:#16a085;">20. "Abhi hum sab kuch pause kar rahe hain."</strong><p><em>Reply:</em> "Totally makes sense. Par jab aap dobara start karenge, us time ke liye — kya main aapke LinkedIn par connect ho sakta hu taaki hum touch mein rahein?"<br><small style="color:var(--text-muted);">🧠 Zero pressure networking — aaj ki No, 6 mahine baad ki Yes ban sakti hai.</small></p></div>

            <div class="guide-card" style="background:rgba(241,196,15,0.08);border-color:#f1c40f;">
                <strong class="guide-label" style="color:#f39c12;">👑 Master Rule of Objection Handling</strong>
                <p>Aapka goal objection ko haraana nahi, absorb karna hai. Aikido judo approach:<br>
                ✅ <strong>Agree & Validate:</strong> "You are right" se shuru karo.<br>
                ✅ <strong>Never Argue:</strong> "Lekin sir humara product..." kabhi mat bolo.<br>
                ✅ <strong>End with a Question:</strong> "Fair enough?", "Make sense?", "Kya hum Thursday connect karein?"</p>
            </div>
        ',
        'content_english' => '
            <h3 style="font-size:1rem;margin-bottom:0.8rem;">🛡️ Objection Handling Playbook (English)</h3>
            <div class="guide-card"><strong class="guide-label" style="color:#c0392b;">1. "Just send me an email."</strong><p><em>Reply:</em> "100%, I\'ll send it right now. One quick thing — our portfolio can be confusing because we\'ve worked across many industries. Can I take 2 minutes to understand your main goal? That way I only send what\'s actually relevant, not spam your inbox."</p></div>
            <div class="guide-card"><strong class="guide-label" style="color:#c0392b;">2. "I\'m busy / heading into a meeting."</strong><p><em>Reply:</em> "Oh, completely my bad! Can I call you tomorrow at the same time, or would you prefer I leave a quick voice note on WhatsApp for when you\'re free?"</p></div>
            <div class="guide-card"><strong class="guide-label" style="color:#e67e22;">3. "We already have an in-house team."</strong><p><em>Reply:</em> "That\'s awesome! Most successful companies do. We don\'t come to replace them — we work as an additional Think-Tank to give them a fresh external perspective. Would your team be open to that?"</p></div>
            <div class="guide-card"><strong class="guide-label" style="color:#e67e22;">4. "We\'re already working with an agency."</strong><p><em>Reply:</em> "That\'s great — means you\'re already focused on growth. Out of curiosity, are you 100% happy with their results, or are there areas you wish they\'d improve?"</p></div>
            <div class="guide-card"><strong class="guide-label" style="color:#8e44ad;">5. "We don\'t have budget right now."</strong><p><em>Reply:</em> "I completely understand. My goal isn\'t to take your money today. I just want to build a relationship so when your budget is ready in 3-6 months, you know exactly what value we bring. Can we do a 10-minute call next week?"</p></div>
            <div class="guide-card"><strong class="guide-label" style="color:#8e44ad;">6. "What\'s your price? Just tell me."</strong><p><em>Reply:</em> "I wouldn\'t want to throw out a number without understanding your goals — it would be like a doctor prescribing medicine without a check-up. Can we do a quick 10-minute audit call first so I can give you an exact ROI and cost?"</p></div>
            <div class="guide-card" style="background:rgba(241,196,15,0.08);border-color:#f1c40f;"><strong class="guide-label" style="color:#f39c12;">👑 Master Rule</strong><p>Your goal is not to defeat the objection — it is to <strong>absorb it like Aikido/Judo</strong> and redirect the energy in your favor.<br>✅ Always start with "You\'re right" or "I understand."<br>✅ Never argue back.<br>✅ End every reply with a question to regain conversational control.</p></div>
        ',
        'content_hindi' => '
            <h3 style="font-size:1rem;margin-bottom:0.8rem;">🛡️ आपत्ति संभालना (हिंदी)</h3>
            <div class="guide-card"><strong class="guide-label" style="color:#c0392b;">१. "मुझे एक ईमेल भेज दो।"</strong><p><em>जवाब:</em> "बिल्कुल, अभी भेजता हूँ। बस एक छोटी सी बात — आपका मुख्य लक्ष्य क्या है? ताकि मैं सिर्फ वही भेजूँ जो आपके काम का हो।"</p></div>
            <div class="guide-card"><strong class="guide-label" style="color:#e67e22;">२. "हमारी पहले से एक इन-हाउस टीम है।"</strong><p><em>जवाब:</em> "बहुत अच्छी बात है! हम उन्हें बदलने नहीं, बल्कि एक थिंक-टैंक की तरह अतिरिक्त सहयोग देने आए हैं।"</p></div>
            <div class="guide-card"><strong class="guide-label" style="color:#8e44ad;">३. "अभी बजट नहीं है।"</strong><p><em>जवाब:</em> "बिल्कुल समझ में आता है। मेरा लक्ष्य अभी पैसे लेना नहीं है — बस एक रिश्ता बनाना है ताकि जब बजट हो, आप जानें हम क्या दे सकते हैं।"</p></div>
            <div class="guide-card" style="background:rgba(241,196,15,0.08);border-color:#f1c40f;"><strong class="guide-label" style="color:#f39c12;">👑 मुख्य नियम</strong><p>आपत्ति को हराना नहीं, अवशोषित करना है। हमेशा "आप सही हैं" से शुरू करें। कभी बहस न करें। हर जवाब के अंत में एक सवाल पूछें।</p></div>
        ',
    ],

    // ─── GUIDE 6: EXPLORATION CALL FRAMEWORK ───────────────────────────────
    [
        'id'          => 'g-006',
        'category'    => '🩺 EXPLORATION CALL',
        'icon'        => '🎯',
        'title'       => 'The 15-Minute "Exploration Call" Framework',
        'description' => 'Set Frame ➔ Diagnose Pain ➔ Bridge Gap ➔ Micro-Close. The exact structure of a consultative discovery call.',
        'badge'       => '4-STEP CALL',
        'content_hinglish' => '
            <h3 style="font-size:1rem;margin-bottom:0.8rem;">🩺 Exploration Call Framework (Hinglish)</h3>
            <p style="color:var(--text-muted);font-size:0.79rem;margin-bottom:1rem;">Prospect ne bol diya "Tuesday 15 minute baat karte hain" — ab yeh 4-step framework follow karo:</p>

            <div class="guide-card" style="border-left:3px solid #3498db;">
                <strong class="guide-label" style="color:#3498db;">Step 1: Set the Frame (2 minutes)</strong>
                <p>Call shuru hote hi control lo. Script:</p>
                <div class="hook-box" style="margin-top:0.5rem;"><div class="copyable-text">"Hi [Name], time nikalne ke liye thanks. Jaisa maine bataya tha, yeh koi lamba sales presentation nahi hai. Main bas aapse 3-4 sawal puchunga aapke current offline setup ke baare mein. Agar mujhe laga ki humara system aapke business mein fit baithega, toh main bataunga kaise. Agar nahi, toh main clearly bata dunga. Sound fair?"</div><button type="button" onclick="copyHook(this)" class="copy-btn" style="margin-top:0.4rem;">📋 Copy</button></div>
                <small style="color:var(--text-muted);">🧠 "Sound fair?" se pehli \'Yes\' nikal li. Hard-selling nahi hogi — dimaag shant.</small>
            </div>

            <div class="guide-card" style="border-left:3px solid #e74c3c;">
                <strong class="guide-label" style="color:#e74c3c;">Step 2: The Diagnosis — Dard Bahar Nikalna (5 minutes)</strong>
                <p>Unke current process par sawal pucho. Unhe realize karwao kahan waste ho raha hai:</p>
                <div class="hook-box" style="margin-top:0.5rem;"><div class="copyable-text">"So [Name], abhi aapke paas nayi leads ya orders kaise aate hain? Pura manual word-of-mouth hai ya WhatsApp ke through?"</div><button type="button" onclick="copyHook(this)" class="copy-btn" style="margin-top:0.4rem;">📋 Copy</button></div>
                <div class="hook-box"><div class="copyable-text">"Jab koi naya customer inquiry karta hai, toh usko follow-up karne ka process kitna manual hai aapke end par?"</div><button type="button" onclick="copyHook(this)" class="copy-btn" style="margin-top:0.4rem;">📋 Copy</button></div>
                <div class="hook-box"><div class="copyable-text">"Agar aapka business abhi 2x grow ho jaye, toh kya aapka current manual system utne orders/clients handle kar payega bina tootay?"</div><button type="button" onclick="copyHook(this)" class="copy-btn" style="margin-top:0.4rem;">📋 Copy</button></div>
                <small style="color:var(--text-muted);">🧠 Socratic Questioning — jab wo bolte "Nahi, manual handle nahi hoga," wo khud ko sell kar rahe hain.</small>
            </div>

            <div class="guide-card" style="border-left:3px solid #27ae60;">
                <strong class="guide-label" style="color:#27ae60;">Step 3: The Gap Bridge — Solution Batana (5 minutes)</strong>
                <div class="hook-box"><div class="copyable-text">"Got it. Toh problem quality ya service ki nahi hai, problem \'System\' ki hai. Jo humne baaki local businesses ke sath kiya hai, wo yeh hai ki humne ek simple landing page aur WhatsApp automation ka loop bana diya. Iska matlab hai ki jab aap so rahe hote hain, tab bhi system aapke liye inquiries capture aur filter kar raha hota hai. Ek digital salesman jo 24/7 kaam karta hai."</div><button type="button" onclick="copyHook(this)" class="copy-btn" style="margin-top:0.4rem;">📋 Copy</button></div>
            </div>

            <div class="guide-card" style="border-left:3px solid #8e44ad;">
                <strong class="guide-label" style="color:#8e44ad;">Step 4: The Micro-Close — Next Step Book Karo (3 minutes)</strong>
                <p>Abhi bhi price mat batao. Next step book karo:</p>
                <div class="hook-box"><div class="copyable-text">"Dekhiye [Name], theoretically yeh aapke business par 100% apply hota hai. Agar aap open hain, toh main aapke specific business ke liye ek \'Blueprint\' ya \'Mockup\' design karta hu. Hum Friday ko 10 minute connect karte hain jahan main aapko exact ROI aur cost bata dunga. Should we lock Friday?"</div><button type="button" onclick="copyHook(this)" class="copy-btn" style="margin-top:0.4rem;">📋 Copy</button></div>
            </div>
        ',
        'content_english' => '
            <h3 style="font-size:1rem;margin-bottom:0.8rem;">🩺 15-Min Exploration Call (English)</h3>
            <div class="guide-card" style="border-left:3px solid #3498db;"><strong class="guide-label" style="color:#3498db;">Step 1: Set the Frame</strong><div class="hook-box"><div class="copyable-text">"Hi [Name], thanks for the time. As I mentioned, this isn\'t a long sales presentation. I just have 3-4 questions about your current setup. If I think our system fits your business, I\'ll tell you how. If not, I\'ll say so clearly. Sound fair?"</div><button type="button" onclick="copyHook(this)" class="copy-btn" style="margin-top:0.4rem;">📋 Copy</button></div></div>
            <div class="guide-card" style="border-left:3px solid #e74c3c;"><strong class="guide-label" style="color:#e74c3c;">Step 2: Diagnose — Draw Out the Pain</strong><div class="hook-box"><div class="copyable-text">"How do new leads or orders come to you right now? Is it all manual word-of-mouth or through WhatsApp?"</div><button type="button" onclick="copyHook(this)" class="copy-btn" style="margin-top:0.4rem;">📋 Copy</button></div><div class="hook-box"><div class="copyable-text">"If your business doubled tomorrow, would your current manual system handle double the orders without breaking?"</div><button type="button" onclick="copyHook(this)" class="copy-btn" style="margin-top:0.4rem;">📋 Copy</button></div></div>
            <div class="guide-card" style="border-left:3px solid #27ae60;"><strong class="guide-label" style="color:#27ae60;">Step 3: Bridge the Gap</strong><div class="hook-box"><div class="copyable-text">"Got it. So the issue isn\'t quality — it\'s the system. What we\'ve done for other local businesses is build a simple landing page + WhatsApp automation loop. Which means even when you\'re sleeping, the system captures and filters inquiries. A digital salesman working 24/7."</div><button type="button" onclick="copyHook(this)" class="copy-btn" style="margin-top:0.4rem;">📋 Copy</button></div></div>
            <div class="guide-card" style="border-left:3px solid #8e44ad;"><strong class="guide-label" style="color:#8e44ad;">Step 4: Micro-Close — Book Next Step</strong><div class="hook-box"><div class="copyable-text">"Theoretically this applies 100% to your business. If you\'re open, I\'ll design a Blueprint/Mockup specific to you. We can connect Friday for 10 minutes where I give you the exact ROI and cost. Shall we lock Friday?"</div><button type="button" onclick="copyHook(this)" class="copy-btn" style="margin-top:0.4rem;">📋 Copy</button></div></div>
        ',
        'content_hindi' => '
            <h3 style="font-size:1rem;margin-bottom:0.8rem;">🩺 15-मिनट एक्सप्लोरेशन कॉल (हिंदी)</h3>
            <div class="guide-card" style="border-left:3px solid #3498db;"><strong class="guide-label" style="color:#3498db;">चरण १: फ्रेम सेट करना</strong><div class="hook-box"><div class="copyable-text">"नमस्ते [Name], समय निकालने के लिए धन्यवाद। जैसा मैंने बताया था, यह कोई लंबी सेल्स प्रेजेंटेशन नहीं है। मैं बस 3-4 सवाल पूछूँगा। अगर हमारा सिस्टम फिट बैठा, बताऊँगा। नहीं तो साफ कह दूँगा। ठीक है?"</div><button type="button" onclick="copyHook(this)" class="copy-btn" style="margin-top:0.4rem;">📋 Copy</button></div></div>
            <div class="guide-card" style="border-left:3px solid #e74c3c;"><strong class="guide-label" style="color:#e74c3c;">चरण २: दर्द निकालना</strong><div class="hook-box"><div class="copyable-text">"अभी आपके पास नए लीड्स या ऑर्डर कैसे आते हैं? पूरा manual word-of-mouth है या WhatsApp के ज़रिये?"</div><button type="button" onclick="copyHook(this)" class="copy-btn" style="margin-top:0.4rem;">📋 Copy</button></div></div>
            <div class="guide-card" style="border-left:3px solid #27ae60;"><strong class="guide-label" style="color:#27ae60;">चरण ३: अंतर पाटना</strong><div class="hook-box"><div class="copyable-text">"तो समस्या quality की नहीं, system की है। हमने दूसरे local businesses के लिए landing page + WhatsApp automation loop बनाया है — एक digital salesman जो 24/7 काम करता है।"</div><button type="button" onclick="copyHook(this)" class="copy-btn" style="margin-top:0.4rem;">📋 Copy</button></div></div>
        ',
    ],

    // ─── GUIDE 7: ANTI-GHOSTING SYSTEM ─────────────────────────────────────
    [
        'id'          => 'g-007',
        'category'    => '👻 ANTI-GHOSTING',
        'icon'        => '👻',
        'title'       => 'The 5-Step Anti-Ghosting Follow-Up System',
        'description' => 'Accountability Trap ➔ A/B/C Options ➔ Meme/Humor ➔ Breakup Text ➔ Re-Engagement for ghosted prospects.',
        'badge'       => '5-TOUCH SYSTEM',
        'content_hinglish' => '
            <h3 style="font-size:1rem;margin-bottom:0.8rem;">👻 Anti-Ghosting System (Hinglish)</h3>
            <p style="color:var(--text-muted);font-size:0.79rem;margin-bottom:1rem;">Proposal bheja, meeting ki — aur prospect ne reply dena band kar diya? Yeh 5-touch system use karo:</p>

            <div class="guide-card" style="border-left:3px solid #3498db;">
                <strong class="guide-label" style="color:#3498db;">Touch 1 (Day 2): The Accountability Trap</strong>
                <p>Unko unki hi baat yaad dilao:</p>
                <div class="hook-box"><div class="copyable-text">"Hi [Name], meeting mein aapne bataya tha ki aap manual order taking se pareshan hain aur usko automate karna chahte hain. Maine solution bhej diya hai. Are we still doing this, ya priority change ho gayi hai?"</div><button type="button" onclick="copyHook(this)" class="copy-btn" style="margin-top:0.4rem;">📋 Copy</button></div>
                <small style="color:var(--text-muted);">🧠 Problem unki thi, aapki nahi — yaad dila rahe ho.</small>
            </div>

            <div class="guide-card" style="border-left:3px solid #e67e22;">
                <strong class="guide-label" style="color:#e67e22;">Touch 2 (Day 4): A/B/C Options (Reducing Friction)</strong>
                <p>Sochne ka load mat do, sirf options do:</p>
                <div class="hook-box"><div class="copyable-text">"Hey [Name], I know aap busy honge. Mere paas ek rule hai ki main apne clients ko spam nahi karta. Ek quick reply kar dijiye:\nA) Aap abhi ready hain, bas time nahi mila dekhne ka.\nB) Budget ya pricing ka issue lag raha hai.\nC) Abhi yeh priority nahi hai, main baad mein call karu.\nJust reply with A, B, or C."</div><button type="button" onclick="copyHook(this)" class="copy-btn" style="margin-top:0.4rem;">📋 Copy</button></div>
            </div>

            <div class="guide-card" style="border-left:3px solid #f1c40f;">
                <strong class="guide-label" style="color:#f39c12;">Touch 3 (Day 7): Pattern Interrupt (Humor/Meme)</strong>
                <p>Formal hona band karo. Ek funny meme/GIF bhejo + yeh text:</p>
                <div class="hook-box"><div class="copyable-text">"Haha, looks like you are super busy [Name]! Did you solve the manual lead problem yet? 😄"</div><button type="button" onclick="copyHook(this)" class="copy-btn" style="margin-top:0.4rem;">📋 Copy</button></div>
                <small style="color:var(--text-muted);">🧠 Pattern shift karo — formal se informal. Humor reconnects.</small>
            </div>

            <div class="guide-card" style="border-left:3px solid #c0392b;">
                <strong class="guide-label" style="color:#c0392b;">Touch 4 (Day 10): The Breakup Text ⚡ MOST POWERFUL</strong>
                <p>Deal table se hatao. FOMO trigger karo:</p>
                <div class="hook-box"><div class="copyable-text">"Hi [Name]. Lagta hai abhi aapke business mein is online shift ki timing thodi off hai. Main genuinely push nahi karna chahta. Main abhi ke liye aapki file close kar raha hu taaki mera system aapko faltu automated follow-ups na bheje. Jab bhi aap ready ho apne system ko automate karne ke liye, you have my number. Have a great quarter ahead!"</div><button type="button" onclick="copyHook(this)" class="copy-btn" style="margin-top:0.4rem;">📋 Copy</button></div>
                <small style="color:var(--text-muted);">🧠 Loss Aversion — 50% ghosted log is message par reply karte hain: "No no wait, please close mat karo!"</small>
            </div>

            <div class="guide-card" style="border-left:3px solid #27ae60;">
                <strong class="guide-label" style="color:#27ae60;">Touch 5 (After 2-3 Months): The Re-Engagement</strong>
                <p>Value bomb bhejo — no pressure:</p>
                <div class="hook-box"><div class="copyable-text">"Hey [Name], hope business acha chal raha hai. Aaj ek naya WhatsApp automation feature launch hua jo specially [Unki industry] ke liye bohot acha hai. Mujhe aapki yaad aayi so thought of sharing this quick 1-min video. No need to reply, just thought you\'d find it useful!"</div><button type="button" onclick="copyHook(this)" class="copy-btn" style="margin-top:0.4rem;">📋 Copy</button></div>
                <small style="color:var(--text-muted);">🧠 Value-first rekindling — unke dimaag mein helpful expert ki image banao.</small>
            </div>
        ',
        'content_english' => '
            <h3 style="font-size:1rem;margin-bottom:0.8rem;">👻 Anti-Ghosting System (English)</h3>
            <div class="guide-card" style="border-left:3px solid #3498db;"><strong class="guide-label" style="color:#3498db;">Touch 1 (Day 2): Accountability Trap</strong><div class="hook-box"><div class="copyable-text">"Hi [Name], in our meeting you mentioned you were frustrated with manual order taking and wanted to automate it. I sent the solution. Are we still moving forward, or has the priority changed?"</div><button type="button" onclick="copyHook(this)" class="copy-btn" style="margin-top:0.4rem;">📋 Copy</button></div></div>
            <div class="guide-card" style="border-left:3px solid #e67e22;"><strong class="guide-label" style="color:#e67e22;">Touch 2 (Day 4): A/B/C Options</strong><div class="hook-box"><div class="copyable-text">"Hey [Name], I know you\'re busy. I have a rule not to spam clients. Just reply with a letter:\nA) Ready to move, just haven\'t had time to look.\nB) Budget/pricing concern.\nC) Not a priority right now, follow up later.\nJust reply A, B, or C."</div><button type="button" onclick="copyHook(this)" class="copy-btn" style="margin-top:0.4rem;">📋 Copy</button></div></div>
            <div class="guide-card" style="border-left:3px solid #c0392b;"><strong class="guide-label" style="color:#c0392b;">Touch 4 (Day 10): The Breakup Text ⚡</strong><div class="hook-box"><div class="copyable-text">"Hi [Name]. It looks like the timing is a bit off for this online shift right now. I genuinely don\'t want to push. I\'m closing your file for now so my system doesn\'t send you annoying automated follow-ups. Whenever you\'re ready to automate your system, you have my number. Have a great quarter!"</div><button type="button" onclick="copyHook(this)" class="copy-btn" style="margin-top:0.4rem;">📋 Copy</button></div><small style="color:var(--text-muted);">🧠 Loss Aversion — 50% of ghosted prospects reply to this: "No no wait, don\'t close!"</small></div>
            <div class="guide-card" style="border-left:3px solid #27ae60;"><strong class="guide-label" style="color:#27ae60;">Touch 5 (2-3 Months): Re-Engagement</strong><div class="hook-box"><div class="copyable-text">"Hey [Name], hope business is going well. A new WhatsApp automation feature just launched that\'s specifically great for [their industry]. Reminded me of you, so I thought I\'d share this quick 1-min video. No need to reply — just thought you\'d find it useful!"</div><button type="button" onclick="copyHook(this)" class="copy-btn" style="margin-top:0.4rem;">📋 Copy</button></div></div>
        ',
        'content_hindi' => '
            <h3 style="font-size:1rem;margin-bottom:0.8rem;">👻 एंटी-घोस्टिंग सिस्टम (हिंदी)</h3>
            <div class="guide-card" style="border-left:3px solid #3498db;"><strong class="guide-label" style="color:#3498db;">टच १ (दिन २): जवाबदेही जाल</strong><div class="hook-box"><div class="copyable-text">"नमस्ते [Name], मीटिंग में आपने बताया था कि आप manual order taking से परेशान हैं। मैंने solution भेज दिया है। क्या हम अभी भी आगे बढ़ रहे हैं?"</div><button type="button" onclick="copyHook(this)" class="copy-btn" style="margin-top:0.4rem;">📋 Copy</button></div></div>
            <div class="guide-card" style="border-left:3px solid #c0392b;"><strong class="guide-label" style="color:#c0392b;">टच ४ (दिन १०): ब्रेकअप टेक्स्ट ⚡</strong><div class="hook-box"><div class="copyable-text">"नमस्ते [Name]. लगता है अभी आपके व्यवसाय में इस online shift की timing थोड़ी off है। मैं अभी के लिए आपकी file बंद कर रहा हूँ। जब भी आप तैयार हों, आपके पास मेरा नंबर है। शुभकामनाएँ!"</div><button type="button" onclick="copyHook(this)" class="copy-btn" style="margin-top:0.4rem;">📋 Copy</button></div><small style="color:var(--text-muted);">🧠 50% ghost किए गए लोग इस पर जवाब देते हैं: "रुको, बंद मत करो!"</small></div>
        ',
    ],

    // ─── GUIDE 8: EXECUTION DOs & DON'Ts ───────────────────────────────────
    [
        'id'          => 'g-008',
        'category'    => '🎙️ EXECUTION RULES',
        'icon'        => '🎙️',
        'title'       => 'Cold Calling Execution DOs & DON\'Ts Masterclass',
        'description' => 'Tonality, Hook Execution, Objection Aikido, Mindset & Pipeline Strategy — the complete performance guide.',
        'badge'       => 'DO\'s & DON\'Ts',
        'content_hinglish' => '
            <h3 style="font-size:1rem;margin-bottom:0.8rem;">🎙️ Execution Rules (Hinglish)</h3>

            <p style="font-size:0.82rem;font-weight:700;margin:0.4rem 0;">🎙️ 1. Tonality & Aawaz</p>
            <div class="dos-grid">
                <div class="do-box">
                    <div style="color:#27ae60;font-weight:700;font-size:0.78rem;margin-bottom:0.3rem;">✅ DO\'s</div>
                    <ul style="margin:0;padding-left:1rem;font-size:0.78rem;line-height:1.6;">
                        <li>Dheere bolo — jaise dost ko rasta puchte ho</li>
                        <li>Peer-to-Peer tone — ek business owner doosre se baat karta hai</li>
                        <li>Genuine laugh — awkward moments par haso</li>
                        <li>Embrace silence — question puchne ke baad chup raho</li>
                    </ul>
                </div>
                <div class="dont-box">
                    <div style="color:#c0392b;font-weight:700;font-size:0.78rem;margin-bottom:0.3rem;">❌ DON\'Ts</div>
                    <ul style="margin:0;padding-left:1rem;font-size:0.78rem;line-height:1.6;">
                        <li>Never say "Sir" or "Ma\'am" — telemarketer alarm bajta hai</li>
                        <li>No "Salesman Breath" — ek saans mein script mat bolo</li>
                        <li>Fake excitement mat dikhao — "Hello sir!! How are you today!!"</li>
                    </ul>
                </div>
            </div>

            <p style="font-size:0.82rem;font-weight:700;margin:1rem 0 0.4rem;">🧠 2. Hook & Pattern Interrupt</p>
            <div class="dos-grid">
                <div class="do-box">
                    <div style="color:#27ae60;font-weight:700;font-size:0.78rem;margin-bottom:0.3rem;">✅ DO\'s</div>
                    <ul style="margin:0;padding-left:1rem;font-size:0.78rem;line-height:1.6;">
                        <li>Radical Honesty: "This is a cold call."</li>
                        <li>Provide the Out: "Aap chaho toh phone cut karo..."</li>
                        <li>Micro-Commitment: Sirf "30 seconds" maango</li>
                        <li>Situational Empathy: "Monday morning rush mein..."</li>
                    </ul>
                </div>
                <div class="dont-box">
                    <div style="color:#c0392b;font-weight:700;font-size:0.78rem;margin-bottom:0.3rem;">❌ DON\'Ts</div>
                    <ul style="margin:0;padding-left:1rem;font-size:0.78rem;line-height:1.6;">
                        <li>Jhooth mat bolo: "Main sirf advice lena chahta tha"</li>
                        <li>"Is this a good time?" kabhi mat pucho</li>
                        <li>Maafi mat maango: "Sorry to disturb you"</li>
                    </ul>
                </div>
            </div>

            <p style="font-size:0.82rem;font-weight:700;margin:1rem 0 0.4rem;">🥷 3. Objection Handling (Aikido Strategy)</p>
            <div class="dos-grid">
                <div class="do-box">
                    <div style="color:#27ae60;font-weight:700;font-size:0.78rem;margin-bottom:0.3rem;">✅ DO\'s</div>
                    <ul style="margin:0;padding-left:1rem;font-size:0.78rem;line-height:1.6;">
                        <li>Validate & Agree First: "That\'s awesome!"</li>
                        <li>Conditional Yes: "100% bhej dunga... par pehle ek question"</li>
                        <li>Pre-Qualify: "Kya aapko actually iski zarurat hai?"</li>
                        <li>Pivot to Enhancement: "Hum replace nahi, support karne aaye hain"</li>
                    </ul>
                </div>
                <div class="dont-box">
                    <div style="color:#c0392b;font-weight:700;font-size:0.78rem;margin-bottom:0.3rem;">❌ DON\'Ts</div>
                    <ul style="margin:0;padding-left:1rem;font-size:0.78rem;line-height:1.6;">
                        <li>Never argue: "Lekin sir aapki website kharab hai"</li>
                        <li>Competitor ki buraai mat karo</li>
                        <li>Phone par price defend mat karo</li>
                    </ul>
                </div>
            </div>

            <p style="font-size:0.82rem;font-weight:700;margin:1rem 0 0.4rem;">♟️ 4. Mindset & Pipeline Strategy</p>
            <div class="dos-grid">
                <div class="do-box">
                    <div style="color:#27ae60;font-weight:700;font-size:0.78rem;margin-bottom:0.3rem;">✅ DO\'s</div>
                    <ul style="margin:0;padding-left:1rem;font-size:0.78rem;line-height:1.6;">
                        <li>"10 Nos" challenge karo — Yes nahi, 10 No dhoondho</li>
                        <li>Takeaway: "Lagta hai aapki file close kar du"</li>
                        <li>Hyper-Anchor: Personal interest hook banao (biryani, chai)</li>
                        <li>Pattern change karo: call → voice note → meme → breakup text</li>
                    </ul>
                </div>
                <div class="dont-box">
                    <div style="color:#c0392b;font-weight:700;font-size:0.78rem;margin-bottom:0.3rem;">❌ DON\'Ts</div>
                    <ul style="margin:0;padding-left:1rem;font-size:0.78rem;line-height:1.6;">
                        <li>Guilt-trip mat do: "Aapne reply nahi kiya"</li>
                        <li>Ghosting personally mat lo</li>
                        <li>Ek hi style mein push mat karo</li>
                    </ul>
                </div>
            </div>
        ',
        'content_english' => '
            <h3 style="font-size:1rem;margin-bottom:0.8rem;">🎙️ Execution DOs & DON\'Ts (English)</h3>
            <p style="font-size:0.82rem;font-weight:700;margin:0.4rem 0;">🎙️ Tonality</p>
            <div class="dos-grid">
                <div class="do-box"><div style="color:#27ae60;font-weight:700;font-size:0.78rem;margin-bottom:0.3rem;">✅ DO\'s</div><ul style="margin:0;padding-left:1rem;font-size:0.78rem;line-height:1.6;"><li>Speak slow — like asking a friend for directions</li><li>Peer-to-peer tone — consultant, not subordinate</li><li>Genuine laughs — makes you human, not a sales robot</li><li>Embrace silence after questions</li></ul></div>
                <div class="dont-box"><div style="color:#c0392b;font-weight:700;font-size:0.78rem;margin-bottom:0.3rem;">❌ DON\'Ts</div><ul style="margin:0;padding-left:1rem;font-size:0.78rem;line-height:1.6;"><li>Never say "Sir" or "Ma\'am"</li><li>No "Salesman Breath" — don\'t rush the script</li><li>No fake excitement: "Hello Sir!! How are you today!!"</li></ul></div>
            </div>
            <p style="font-size:0.82rem;font-weight:700;margin:1rem 0 0.4rem;">♟️ Mindset</p>
            <div class="dos-grid">
                <div class="do-box"><div style="color:#27ae60;font-weight:700;font-size:0.78rem;margin-bottom:0.3rem;">✅ DO\'s</div><ul style="margin:0;padding-left:1rem;font-size:0.78rem;line-height:1.6;"><li>"10 Nos Challenge" — call to collect No\'s, not Yes\'s</li><li>Takeaway when ghosted: "Should I close your file?"</li><li>Hyper-Anchor: attach a personal hook (favourite food, etc.)</li></ul></div>
                <div class="dont-box"><div style="color:#c0392b;font-weight:700;font-size:0.78rem;margin-bottom:0.3rem;">❌ DON\'Ts</div><ul style="margin:0;padding-left:1rem;font-size:0.78rem;line-height:1.6;"><li>Never guilt-trip: "You didn\'t reply to my email"</li><li>Never take ghosting personally</li><li>Don\'t repeat the same follow-up style — vary the channel</li></ul></div>
            </div>
        ',
        'content_hindi' => '
            <h3 style="font-size:1rem;margin-bottom:0.8rem;">🎙️ DO\'s & DON\'Ts (हिंदी)</h3>
            <div class="dos-grid">
                <div class="do-box"><div style="color:#27ae60;font-weight:700;font-size:0.78rem;margin-bottom:0.3rem;">✅ करें</div><ul style="margin:0;padding-left:1rem;font-size:0.78rem;line-height:1.6;"><li>धीरे बोलें — जैसे किसी दोस्त से बात कर रहे हों</li><li>Peer-to-Peer tone — एक सलाहकार की तरह</li><li>सवाल के बाद चुप रहें — उन्हें बोलने दें</li><li>10 No चुनौती — Yes नहीं, No जमा करो</li></ul></div>
                <div class="dont-box"><div style="color:#c0392b;font-weight:700;font-size:0.78rem;margin-bottom:0.3rem;">❌ न करें</div><ul style="margin:0;padding-left:1rem;font-size:0.78rem;line-height:1.6;"><li>कभी "सर/मैम" मत कहें</li><li>एक सांस में पूरी script मत बोलें</li><li>Ghosting को व्यक्तिगत मत लें</li></ul></div>
            </div>
        ',
    ],

    // ─── GUIDE 9: EMOTIONAL INTELLIGENCE ───────────────────────────────────
    [
        'id'          => 'g-009',
        'category'    => '🎭 EMOTIONAL INTELLIGENCE',
        'icon'        => '🎭',
        'title'       => 'Mastering Emotions & Client Nature During Calls',
        'description' => 'De-escalate angry calls, handle rude/skeptical prospects, control your own heart-rate and anxiety, and mirror speech pacing.',
        'badge'       => 'EQ MASTERCLASS',
        'content_hinglish' => '
            <h3 style="font-size:1rem;margin-bottom:0.8rem;">🎭 Emotional Intelligence (Hinglish)</h3>
            <p style="color:var(--text-muted);font-size:0.79rem;margin-bottom:1rem;">Call par client ke mood aur apne emotions ko control karne ki complete guide:</p>

            <div class="guide-card"><strong class="guide-label" style="color:#c0392b;">😡 1. Angry / Irritated Prospects (Gussa Shaant Karna)</strong><p>Agar prospect chilaye ya angry ho: <strong>Never argue back.</strong> Unki feeling se agree karo.<br><em>"100% Rahul, aap bilkul sahi ho. Cold calls irritate karti hain. Main abhi phone rakh deta hu."</em><br>Jab aap unexpected agreement dete ho, gussa turant fuse ho jata hai. Unka brain "mujhe gusse ka target chahiye" se switch karke "yeh banda alag hai" par aa jata hai.</p></div>

            <div class="guide-card"><strong class="guide-label" style="color:#e67e22;">🤨 2. Skeptical / Suspicious Clients (Shakki Clients)</strong><p>Jo client puchte hain <em>"Tumhara fraud toh nahi hai?"</em> — unhe badi badi baatein mat batao. Risk remove karo:<br><em>"Aap mujhe ₹1 mat do. Pehle free audit video dekho. Agar lagay ki kaam ka hai, tabhi aage baat karenge. Main aapka koi data nahi rakh raha, aur aap kabhi bhi mujhe block kar sakte ho."</em></p></div>

            <div class="guide-card"><strong class="guide-label" style="color:#8e44ad;">👑 3. Egotistical / Rude Clients (Ghamandi Prospect)</strong><p>Egotistical client ka ego stroke karo: <em>"Aapka brand already top class hai, main yahaan reinforcement dene aaya hu, replace karne nahi."</em><br>Unse argue kar ke unka ego hurt mat karo. Unki tareef kar ke specific gap point out karo. Aap unhe SAMARTHAK ki tarah dikhte ho, competition nahi.</p></div>

            <div class="guide-card"><strong class="guide-label" style="color:#27ae60;">🫀 4. Apna Darr Aur Heart-Rate Control Karna</strong><p>Call se pehle deep breath lo. Mindset rakhein: <em>"Mere paas 100 aur numbers hain. Agar yeh cut karta hai toh mere commission par koi fark nahi padega."</em><br>Outcome se detach ho jao. Aap ek doctor ki tarah hain — doctor patient se personal connect nahi karta, woh sirf diagnose karta hai. Detachment = Confidence.</p></div>

            <div class="guide-card"><strong class="guide-label" style="color:#2980b9;">⚡ 5. Matching Client Speed & Tonality (Mirroring)</strong><p>Agar client fast bolta hai, thodi speed badhao. Agar client slow aur serious hai, apni tone heavy, slow aur authoritative banao.<br><strong>Similarity builds trust.</strong> Jab aap unke jaisi hi rhythm mein baat karte ho, unka brain subconsciously decide karta hai ki "yeh banda mujhse relate kar sakta hai."</p></div>

            <div class="guide-card" style="background:rgba(52,152,219,0.07);border-color:#2980b9;">
                <strong class="guide-label" style="color:#2980b9;">🧘 6. Pre-Call Ritual (Anxiety Khatam Karne Ka Formula)</strong>
                <p>Call se 2 minute pehle:<br>
                1. <strong>Power Pose:</strong> 60 seconds ke liye seedhe khade ho jao ya seedhe baitho — chest out.<br>
                2. <strong>Abundance Mantra:</strong> Bol do: <em>"Mujhe is deal ki zarurat nahi hai. Mere paas 100 aur numbers hain."</em><br>
                3. <strong>Tonality Warm-Up:</strong> Ek baar apna naam zor se bolo aur ek deep breath lo.<br>
                Result: Heart-rate normal. Aawaz confident. Zero desperation.</p>
            </div>
        ',
        'content_english' => '
            <h3 style="font-size:1rem;margin-bottom:0.8rem;">🎭 Emotional Intelligence (English)</h3>
            <div class="guide-card"><strong class="guide-label" style="color:#c0392b;">😡 1. De-escalating Angry Prospects</strong><p>Never fight fire with fire. Agree completely: <em>"You\'re 100% right John. Unexpected cold calls are annoying. I\'ll hang up immediately."</em> Sudden radical agreement neutralizes rage instantly — their brain was seeking a target for anger, now there\'s nothing to fight.</p></div>
            <div class="guide-card"><strong class="guide-label" style="color:#e67e22;">🤨 2. Handling Suspicious Clients</strong><p>Don\'t make big promises. Remove all risk: <em>"Don\'t pay us anything today. Review our 2-minute free audit video first. If it makes sense, we proceed. I\'m not storing any data and you can block me anytime."</em></p></div>
            <div class="guide-card"><strong class="guide-label" style="color:#8e44ad;">👑 3. Handling Egotistical/Rude Clients</strong><p>Stroke the ego, don\'t fight it: <em>"Your brand is already top-class. I\'m here to reinforce it, not replace anything."</em> Never argue. Compliment their judgment then point out one specific gap. You appear as a supporter, not a threat.</p></div>
            <div class="guide-card"><strong class="guide-label" style="color:#27ae60;">🫀 4. Managing Your Own Call Anxiety</strong><p>Detach from the outcome. Remind yourself: <em>"I have 100 leads to call. If this prospect hangs up, my business is completely unaffected."</em> Treat yourself like a doctor — they diagnose objectively and never take a patient\'s frustration personally.</p></div>
            <div class="guide-card"><strong class="guide-label" style="color:#2980b9;">⚡ 5. Matching Client Speed (Mirroring)</strong><p>If the client speaks fast, slightly increase your pace. If they\'re slow and serious, make your tone heavy, slow, and authoritative. <strong>Similarity builds trust.</strong> Their brain subconsciously decides: "This person gets me."</p></div>
            <div class="guide-card" style="background:rgba(52,152,219,0.07);border-color:#2980b9;"><strong class="guide-label" style="color:#2980b9;">🧘 6. Pre-Call Ritual</strong><p>2 minutes before every call:<br>1. <strong>Power Pose:</strong> Stand or sit straight, chest out for 60 seconds.<br>2. <strong>Abundance Mantra:</strong> Say: <em>"I don\'t need this deal. I have 100 more numbers."</em><br>3. <strong>Tonality Warm-Up:</strong> Say your name aloud once. Take one deep breath.<br>Result: Normal heart-rate. Confident voice. Zero desperation.</p></div>
        ',
        'content_hindi' => '
            <h3 style="font-size:1rem;margin-bottom:0.8rem;">🎭 भावनात्मक बुद्धिमत्ता (हिंदी)</h3>
            <div class="guide-card"><strong class="guide-label" style="color:#c0392b;">😡 १. गुस्सैले ग्राहकों को शांत करना</strong><p>कभी भी बहस न करें। उनकी बात से सहमति जताएं: <em>"आप बिल्कुल सही कह रहे हैं सर, अवांछित कॉल से गुस्सा आना स्वाभाविक है। मैं अभी फ़ोन रखता हूँ।"</em> अचानक सहमति से गुस्सा तुरंत खत्म हो जाता है।</p></div>
            <div class="guide-card"><strong class="guide-label" style="color:#e67e22;">🤨 २. संदेहास्पद ग्राहकों को संभालना</strong><p>बड़े-बड़े वादे मत करो। जोखिम हटाओ: <em>"आप हमें ₹1 मत दीजिए। पहले free audit video देखिए। अगर काम का लगे तभी आगे बात करेंगे।"</em></p></div>
            <div class="guide-card"><strong class="guide-label" style="color:#27ae60;">🫀 ३. स्वयं के डर पर नियंत्रण</strong><p>परिणाम से दूर रहें। मन में सोचें: <em>"मेरे पास 100 और नंबर हैं। फ़ोन कटने से मुझे कोई फर्क नहीं पड़ता।"</em></p></div>
            <div class="guide-card"><strong class="guide-label" style="color:#2980b9;">⚡ ४. ग्राहक की गति से मेल खाना (Mirroring)</strong><p>अगर ग्राहक तेज़ बोलता है तो थोड़ी गति बढ़ाओ। धीमा और गंभीर है तो अपनी आवाज़ भारी और authoritative करो। समानता विश्वास बनाती है।</p></div>
        ',
    ],

    // ─── GUIDE 10: NAME PSYCHOLOGY + SAAD'S BLUEPRINT ──────────────────────
    [
        'id'          => 'g-010',
        'category'    => '🧨 SAAD\'S BLUEPRINT',
        'icon'        => '🧨',
        'title'       => 'The Name Psychology Rule & Saad\'s Opening Blueprint',
        'description' => '3-ingredient opening formula: Pattern Interrupt + Out-out + Empathy. Plus "Never say Sir/Ma\'am" decoded.',
        'badge'       => 'BLUEPRINT',
        'content_hinglish' => '
            <h3 style="font-size:1rem;margin-bottom:0.8rem;">🧨 Saad\'s Blueprint (Hinglish)</h3>

            <div class="guide-card" style="background:rgba(231,76,60,0.07);border-color:#c0392b;">
                <strong class="guide-label" style="color:#c0392b;">🧠 The "Name Psychology" Rule — Never Say Sir/Ma\'am</strong>
                <p>Jab aap kisi ko "Hello Sir" ya "Yes Ma\'am" bolte ho, aap subconsciously apne aap ko unse neeche position mein daal dete ho.</p>
                <p><strong>Telemarketer Filter:</strong> "Sir/Ma\'am" sunte hi prospect ke dimaag ka alarm bajta hai: "Yeh customer care / sales wala hai." Auto-reject mode on.</p>
                <p><strong>Peer-to-Peer Frame:</strong> Saad apne kisi bhi call mein "Sir" nahi bolta. Woh kehta hai, <em>"Sachin? Sachin, Saad here."</em> Jab aap prospect ko unke first name se bulate ho, aap ek Consultant ki tarah sound karte ho. Log apne barabar walo ki baat sunte hain, subordinate ki nahi.</p>
            </div>

            <div class="guide-card" style="background:rgba(52,152,219,0.07);border-color:#3498db;">
                <strong class="guide-label" style="color:#3498db;">🧨 Saad\'s Opening Formula — The 3 Ingredients</strong>
                <p>Saad ke har opening hook mein 3 specific ingredients hote hain:</p>
                <ol style="margin:0.5rem 0 0 0;padding-left:1.2rem;font-size:0.82rem;line-height:1.7;">
                    <li><strong>Pattern Interrupt:</strong> Aisa kuch bolna jo unhone expect na kiya ho — <em>"Yeh cold call hai."</em></li>
                    <li><strong>The Out-out (Permission):</strong> Unhe phone cut karne ka power dena — <em>"30 seconds hain ya cut karna hai?"</em></li>
                    <li><strong>Empathy/Timing Check:</strong> Unki situation acknowledge karna — <em>"Monday morning rush mein call kar raha hu."</em></li>
                </ol>
            </div>

            <div class="guide-card" style="background:rgba(39,174,96,0.07);border-color:#27ae60;">
                <strong class="guide-label" style="color:#27ae60;">💡 The Ultimate Execution Secret</strong>
                <p>Jab prospect bolta hai <em>"Okay, batao — aapke 30 seconds shuru hote hain,"</em> tab over-excited mat ho jana.</p>
                <p>Saad ki tarah ek deep breath lo, casually kaho <em>"Awesome,"</em> aur apna pitch 1-2 sentence mein do:</p>
                <div class="hook-box"><div class="copyable-text">"Awesome. We are a [Your Niche] company based in [City]. Humne mostly [Industry] ke sath kaam kiya hai, and now we are looking at companies like yours. Is this something you guys are even looking for right now?"</div><button type="button" onclick="copyHook(this)" class="copy-btn" style="margin-top:0.4rem;">📋 Copy</button></div>
                <p style="margin-top:0.5rem;font-size:0.79rem;color:var(--text-muted);">Zero desperation. Sirf logic aur consultation.</p>
            </div>

            <div class="guide-card">
                <strong class="guide-label" style="color:var(--primary-accent);">🎯 The 3-Scenario Pitch Response Map</strong>
                <p><strong style="color:#27ae60;">Scenario A — Yes/Thoda Interest:</strong> <em>"Make sense. Hum Tuesday ko ek quick 15-minute \'Exploration Call\' kar sakte hain? Agar aapko value lage toh great, nahi toh wahi stop. Tuesday 3 PM kaisa rahega?"</em></p>
                <p style="margin-top:0.4rem;"><strong style="color:#c0392b;">Scenario B — No/Not Interested:</strong> <em>"That\'s completely okay! Aapka aur time waste nahi karunga. It was great talking to you [Name]. Have an amazing week!"</em> (Turant phone cut. No desperation.)</p>
                <p style="margin-top:0.4rem;"><strong style="color:#e67e22;">Scenario C — Email me details:</strong> <em>"100%, main bhej deta hu. But honestly [Name], website aur automation ki details bina context ke confusing ho jati hain. Can we do a quick 10-minute call tomorrow? Tomorrow 2 PM works?"</em></p>
            </div>
        ',
        'content_english' => '
            <h3 style="font-size:1rem;margin-bottom:0.8rem;">🧨 Saad\'s Blueprint (English)</h3>
            <div class="guide-card" style="background:rgba(231,76,60,0.07);border-color:#c0392b;"><strong class="guide-label" style="color:#c0392b;">🧠 Never Say Sir/Ma\'am — The Name Psychology Rule</strong><p>Using "Sir/Ma\'am" subconsciously positions you as subordinate, triggering the prospect\'s telemarketer filter. Use their <strong>first name only</strong> — it establishes a peer-to-peer Consultant frame. People listen to peers and consultants, not subordinates.</p></div>
            <div class="guide-card" style="background:rgba(52,152,219,0.07);border-color:#3498db;"><strong class="guide-label" style="color:#3498db;">🧨 The 3-Ingredient Opening Formula</strong><ol style="margin:0.5rem 0 0 0;padding-left:1.2rem;font-size:0.82rem;line-height:1.7;"><li><strong>Pattern Interrupt:</strong> Say something unexpected — "This is a cold call."</li><li><strong>The Out-out:</strong> Give them power to hang up — "30 seconds or cut the call?"</li><li><strong>Empathy Check:</strong> Acknowledge their situation — "Catching you on a Monday morning rush..."</li></ol></div>
            <div class="guide-card" style="background:rgba(39,174,96,0.07);border-color:#27ae60;"><strong class="guide-label" style="color:#27ae60;">💡 After They Say "Okay, Go Ahead"</strong><div class="hook-box"><div class="copyable-text">"Awesome. We are a [Your Niche] company based in [City]. We\'ve mostly worked with [Industry], and now we\'re looking at companies like yours. Is this something you guys are even looking for right now?"</div><button type="button" onclick="copyHook(this)" class="copy-btn" style="margin-top:0.4rem;">📋 Copy</button></div><p style="margin-top:0.5rem;font-size:0.79rem;color:var(--text-muted);">Zero desperation. Pure logic and consultation.</p></div>
            <div class="guide-card"><strong class="guide-label" style="color:var(--primary-accent);">🎯 3-Scenario Response Map</strong><p><strong style="color:#27ae60;">Yes/Interest:</strong> Book 15-min Exploration Call. "Tuesday 3 PM?"</p><p style="margin-top:0.3rem;"><strong style="color:#c0392b;">No/Not Interested:</strong> "That\'s completely okay! Have an amazing week!" (Hang up. No desperation.)</p><p style="margin-top:0.3rem;"><strong style="color:#e67e22;">Send me details:</strong> Redirect to a 10-minute call — "Details are confusing without context. Can we do a quick call tomorrow?"</p></div>
        ',
        'content_hindi' => '
            <h3 style="font-size:1rem;margin-bottom:0.8rem;">🧨 Saad का ब्लूप्रिंट (हिंदी)</h3>
            <div class="guide-card" style="background:rgba(231,76,60,0.07);border-color:#c0392b;"><strong class="guide-label" style="color:#c0392b;">🧠 नाम मनोविज्ञान — कभी "सर/मैम" मत कहें</strong><p>"सर/मैम" कहने से आप स्वतः अधीनस्थ बन जाते हैं। हमेशा <strong>पहले नाम</strong> से बुलाएं — यह एक बराबरी का सलाहकार जैसा फ्रेम बनाता है। लोग बराबर वालों की बात सुनते हैं।</p></div>
            <div class="guide-card" style="background:rgba(52,152,219,0.07);border-color:#3498db;"><strong class="guide-label" style="color:#3498db;">🧨 3-तत्व Opening Formula</strong><ol style="margin:0.5rem 0 0 0;padding-left:1.2rem;font-size:0.82rem;line-height:1.7;"><li><strong>Pattern Interrupt:</strong> अप्रत्याशित कुछ बोलें — "यह एक cold call है।"</li><li><strong>Out-out (अनुमति):</strong> फोन काटने की शक्ति दें — "30 सेकंड हैं या काटना है?"</li><li><strong>Empathy Check:</strong> उनकी स्थिति स्वीकार करें — "Monday morning की भागदौड़ में call कर रहा हूँ।"</li></ol></div>
        ',
    ],
];

// Build JSON map for JS
$guidesJsonMap = [];
foreach ($guides as $g) {
    $guidesJsonMap[$g['id']] = [
        'title'             => $g['title'],
        'content_hinglish'  => $g['content_hinglish'],
        'content_english'   => $g['content_english'],
        'content_hindi'     => $g['content_hindi'],
    ];
}
$guidesJson = json_encode($guidesJsonMap);
?>

<style>
/* ══════════════════════════════════════════════════
   LEARNING HUB — MOBILE-FIRST DOCS STYLE
   ══════════════════════════════════════════════════ */

/* ── PAGE HEADER ── */
.lh-header { text-align: center; padding: 1.5rem 1rem 0.5rem; margin-bottom: 1rem; }
.lh-header h1 { font-size: 1.25rem; font-weight: 900; margin: 0 0 0.3rem; color: var(--text-color); }
.lh-header p { color: var(--text-muted); font-size: 0.8rem; margin: 0; }

/* ── GUIDE CARDS GRID ── */
.guides-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 1rem; padding: 0 1rem 4rem;
}
@media(max-width:600px) {
    .guides-grid { grid-template-columns: 1fr 1fr; gap: 0.7rem; padding: 0 0.6rem 4rem; }
}
@media(max-width:380px) {
    .guides-grid { grid-template-columns: 1fr; }
}
.guide-card-outer {
    background: var(--card-bg); border: 1px solid var(--border-color);
    border-radius: 14px; padding: 1rem; cursor: pointer;
    transition: transform .15s, box-shadow .15s;
}
.guide-card-outer:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,.1); }
.guide-badge {
    display: inline-block; font-size: 0.6rem; font-weight: 700; padding: 2px 7px;
    border-radius: 20px; background: var(--primary-accent); color: #fff; margin-bottom: 0.5rem;
}
.guide-icon { font-size: 1.5rem; margin-bottom: 0.4rem; }
.guide-cat {
    font-size: 0.62rem; font-weight: 700; color: var(--text-muted);
    letter-spacing: .04em; text-transform: uppercase; margin-bottom: 0.3rem;
}
.guide-title { font-size: 0.85rem; font-weight: 800; margin: 0 0 0.3rem; line-height: 1.3; }
.guide-desc { font-size: 0.74rem; color: var(--text-muted); line-height: 1.4; margin: 0 0 0.7rem; }
.open-guide-btn {
    display: inline-block; font-size: 0.74rem; font-weight: 700; padding: 0.35rem 0.8rem;
    border-radius: 8px; background: var(--primary-accent); color: #fff; border: none;
    cursor: pointer; width: 100%; transition: opacity 0.2s;
}
.open-guide-btn:hover { opacity: 0.85; }

/* ── MODAL ── */
#globalGuideModal {
    display: none; position: fixed; inset: 0; z-index: 9999;
    background: rgba(0,0,0,.6); padding: 0.5rem;
    align-items: flex-start; justify-content: center;
    overflow-y: auto; backdrop-filter: blur(3px);
}
#globalGuideModal.open { display: flex; }

.modal-inner {
    background: #fff; border-radius: 18px; width: 100%; max-width: 700px;
    margin: auto; max-height: 94vh; display: flex; flex-direction: column;
    overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.25);
}
[data-theme="dark"] .modal-inner { background: #1a1a1a; }

/* Modal Header */
.modal-head {
    display: flex; align-items: flex-start; justify-content: space-between;
    padding: 1rem 1.2rem 0.8rem; border-bottom: 1px solid #eee;
    gap: 0.5rem; flex-shrink: 0; background: #fafafa;
}
[data-theme="dark"] .modal-head { background: #222; border-bottom-color: #333; }
.modal-title-wrap { flex: 1; min-width: 0; }
.modal-head h2 {
    font-size: 0.92rem; font-weight: 900; margin: 0 0 0.5rem;
    line-height: 1.3; color: var(--text-color);
}
.lang-tabs { display: flex; gap: 0.3rem; flex-wrap: wrap; }
.lang-tab {
    font-size: 0.68rem; padding: 3px 9px; border-radius: 6px;
    border: 1px solid #ddd; background: transparent; cursor: pointer;
    color: #666; white-space: nowrap; transition: all 0.15s;
}
.lang-tab.active { background: var(--primary-accent); border-color: var(--primary-accent); color: #fff; }
.modal-close {
    font-size: 1.1rem; cursor: pointer; background: #f0f0f0; border: none;
    color: #666; flex-shrink: 0; padding: 0.35rem 0.5rem; line-height: 1;
    border-radius: 8px; transition: background 0.15s;
}
.modal-close:hover { background: #e0e0e0; }

/* ── MODAL BODY: DOCS/PDF STYLE ── */
.modal-body {
    flex: 1; overflow-y: auto; padding: 1.2rem 1.4rem;
    font-size: 0.84rem; line-height: 1.65;
    -webkit-overflow-scrolling: touch;
    /* Docs typography */
    color: #2d2d2d;
}
.modal-body h3 {
    font-size: 0.95rem; font-weight: 900; color: #1a1a1a;
    margin: 0 0 1rem; padding-bottom: 0.5rem;
    border-bottom: 2px solid var(--secondary-accent);
}
.modal-body h4 {
    font-size: 0.84rem; font-weight: 800; color: #444;
    margin: 1.2rem 0 0.5rem;
    padding-left: 0.7rem; border-left: 3px solid var(--primary-accent);
}
.modal-body p { margin: 0 0 0.6rem; font-size: 0.82rem; color: #555; }
.modal-body ol, .modal-body ul {
    margin: 0 0 0.7rem; padding-left: 1.4rem; font-size: 0.82rem; color: #555;
}
.modal-body li { margin-bottom: 0.3rem; }
.modal-body strong { color: #1a1a1a; }
.modal-body em { color: var(--primary-accent); font-style: normal; font-weight: 700; }
/* Bigger category headers inside modal */
.modal-body p > strong:first-child { display: block; font-size: 0.8rem; color: #444; margin-bottom: 0.2rem; }

@media(max-width:600px) {
    .modal-body { padding: 1rem 0.9rem; font-size: 0.8rem; }
    .modal-head { padding: 0.8rem 0.9rem; }
    .modal-head h2 { font-size: 0.84rem; }
    /* iOS Safe Area */
    .modal-inner { max-height: calc(100vh - 20px); margin-bottom: env(safe-area-inset-bottom, 10px); }
}

/* ── GUIDE INNER CARDS (doc sections) ── */
.guide-card {
    background: #fafaf8; border: 1px solid #eee;
    border-radius: 10px; padding: 0.8rem 1rem; margin-bottom: 0.7rem;
}
.guide-card p { margin: 0.3rem 0 0; font-size: 0.8rem; line-height: 1.55; color: #555; }
.guide-label { font-size: 0.84rem; font-weight: 800; display: block; margin-bottom: 0.2rem; color: #333; }

/* ── HOOK BOXES (script boxes) ── */
.hook-box {
    background: #0f0f1a; color: #a9dc76; border-radius: 10px;
    padding: 0.75rem 1rem; margin-bottom: 0.6rem;
    font-size: 0.79rem; line-height: 1.55;
    font-family: 'Courier New', Courier, monospace;
    word-break: break-word;
}
.copyable-text { white-space: pre-wrap; }
.hook-meta {
    display: flex; justify-content: space-between; align-items: center;
    margin-bottom: 0.4rem; gap: 0.4rem;
}
.hook-meta span { font-size: 0.62rem; color: rgba(255,255,255,.45); font-family: sans-serif; }
.copy-btn {
    background: rgba(255,255,255,.12); border: none; color: #fff;
    padding: 3px 8px; border-radius: 5px; font-size: 0.65rem;
    cursor: pointer; white-space: nowrap; transition: background .15s;
    font-family: sans-serif; flex-shrink: 0;
}
.copy-btn:hover { background: rgba(255,255,255,.25); }

/* ── DO/DON'T GRID ── */
.dos-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0.6rem; margin-bottom: 0.7rem; }
.do-box { background: #f0fdf4; border: 1px solid #a7f3d0; border-radius: 10px; padding: 0.7rem; font-size: 0.8rem; }
.dont-box { background: #fff5f5; border: 1px solid #fca5a5; border-radius: 10px; padding: 0.7rem; font-size: 0.8rem; }
.do-box strong { color: #065f46; }
.dont-box strong { color: #991b1b; }
@media(max-width:500px) { .dos-grid { grid-template-columns: 1fr; } }

/* ── PSYCHOLOGY HIGHLIGHT BOX ── */
.psych-note {
    background: #fffbeb; border: 1px solid #fcd34d;
    border-left: 4px solid #f59e0b; border-radius: 8px;
    padding: 0.7rem 0.9rem; margin: 0.6rem 0;
    font-size: 0.79rem; color: #78350f; line-height: 1.5;
}
.psych-note strong { color: #92400e; }

/* ── SECTION DIVIDERS ── */
.modal-body hr { border: none; border-top: 1px dashed #eee; margin: 1rem 0; }

/* ── DARK MODE ── */
[data-theme="dark"] .guide-card { background: rgba(255,255,255,.04); border-color: rgba(255,255,255,.08); }
[data-theme="dark"] .guide-card p, [data-theme="dark"] .modal-body { color: #ccc; }
[data-theme="dark"] .guide-label { color: #eee; }
[data-theme="dark"] .modal-body h3, [data-theme="dark"] .modal-body strong { color: #fff; }
[data-theme="dark"] .do-box { background: rgba(39,174,96,.1); border-color: rgba(39,174,96,.3); }
[data-theme="dark"] .dont-box { background: rgba(192,57,43,.1); border-color: rgba(192,57,43,.3); }
[data-theme="dark"] .psych-note { background: rgba(245,158,11,.08); border-color: rgba(245,158,11,.3); color: #fcd34d; }
</style>

<div class="lh-header">
    <div class="guide-icon">📚</div>
    <h1>Sales Masterclass Hub</h1>
    <p>Complete playbooks from the Saad Sales System — 60+ hooks, scripts, objection handling, and EQ guides</p>
</div>

<div class="guides-grid">
<?php foreach ($guides as $g): ?>
    <div class="guide-card-outer" onclick="openGuide('<?= $g['id'] ?>')">
        <div class="guide-badge"><?= htmlspecialchars($g['badge']) ?></div>
        <div class="guide-icon"><?= $g['icon'] ?></div>
        <div class="guide-cat"><?= htmlspecialchars($g['category']) ?></div>
        <div class="guide-title"><?= htmlspecialchars($g['title']) ?></div>
        <div class="guide-desc"><?= htmlspecialchars($g['description']) ?></div>
        <button class="open-guide-btn" type="button">Open Playbook →</button>
    </div>
<?php endforeach; ?>
</div>

<!-- GLOBAL MODAL -->
<div id="globalGuideModal" role="dialog" aria-modal="true">
    <div class="modal-inner" id="modalInner">
        <div class="modal-head">
            <div class="modal-title-wrap">
                <h2 id="modalTitle">—</h2>
                <div class="lang-tabs">
                    <button class="lang-tab active" onclick="switchLang('hinglish')">🇮🇳 Hinglish</button>
                    <button class="lang-tab" onclick="switchLang('english')">🌐 English</button>
                    <button class="lang-tab" onclick="switchLang('hindi')">🇮🇳 हिंदी</button>
                </div>
            </div>
            <button class="modal-close" onclick="closeGuide()" aria-label="Close">✕</button>
        </div>
        <div class="modal-body" id="modalBody"><!-- Dynamic content --></div>
    </div>
</div>

<script>
const GUIDES = <?= $guidesJson ?>;
let activeId = null, activeLang = 'hinglish';

function openGuide(id) {
    activeId = id;
    activeLang = 'hinglish';
    renderModal();
    const m = document.getElementById('globalGuideModal');
    m.classList.add('open');
    document.body.style.overflow = 'hidden';
    document.querySelectorAll('.lang-tab').forEach((t,i) => t.classList.toggle('active', i === 0));
}

function closeGuide() {
    document.getElementById('globalGuideModal').classList.remove('open');
    document.body.style.overflow = '';
    activeId = null;
}

function renderModal() {
    if (!activeId || !GUIDES[activeId]) return;
    const g = GUIDES[activeId];
    document.getElementById('modalTitle').textContent = g.title;
    const key = 'content_' + activeLang;
    document.getElementById('modalBody').innerHTML = g[key] || g['content_hinglish'];
    document.getElementById('modalBody').scrollTop = 0;
}

function switchLang(lang) {
    activeLang = lang;
    document.querySelectorAll('.lang-tab').forEach(t => {
        t.classList.toggle('active',
            (lang === 'hinglish' && t.textContent.includes('Hinglish')) ||
            (lang === 'english'  && t.textContent.includes('English'))  ||
            (lang === 'hindi'    && t.textContent.includes('हिंदी'))
        );
    });
    renderModal();
}

function copyHook(btn) {
    const box  = btn.closest('.hook-box');
    const text = box ? (box.querySelector('.copyable-text') || {innerText:''}).innerText : '';
    if (!text) return;
    navigator.clipboard.writeText(text.trim()).then(() => {
        const orig = btn.innerText;
        btn.innerText = '✓ Copied!';
        btn.style.background = '#27ae60';
        setTimeout(() => { btn.innerText = orig; btn.style.background = 'rgba(255,255,255,0.15)'; }, 1800);
    });
}

// Close on backdrop click
document.getElementById('globalGuideModal').addEventListener('click', function(e) {
    if (e.target === this) closeGuide();
});

// Close on ESC
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeGuide(); });
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
