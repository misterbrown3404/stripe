@extends('layouts.app')
@section('title', 'StreakVibe — Premium')
@section('hide_nav', 'true')

@section('content')
<div style="display:flex;flex-direction:column;min-height:100vh">
    <div style="padding:16px 20px 0;display:flex;align-items:center;gap:10px">
        <a href="{{ url('/profile') }}" style="cursor:pointer;color:#555;font-size:13px;text-decoration:none">← Back</a>
    </div>

    <div class="screen-content" style="padding:16px 20px">
        {{-- Hero --}}
        <div style="text-align:center;padding:20px 0 24px">
            <div style="font-size:48px;margin-bottom:12px">👑</div>
            <div style="font-size:24px;font-weight:700;color:#fff;letter-spacing:-.5px;margin-bottom:6px">Go Premium</div>
            <div style="font-size:13px;color:#555">Unlock your full hustle potential</div>
        </div>

        {{-- Features --}}
        <div class="card" style="margin-bottom:14px;padding:6px 14px">
            <div style="display:flex;align-items:flex-start;gap:12px;padding:12px 0;border-bottom:1px solid #151515">
                <div style="color:#4ade80;font-size:14px;flex-shrink:0;margin-top:1px">✓</div>
                <div>
                    <div style="font-size:13px;color:#ccc;font-weight:500">Unlimited daily tasks</div>
                    <div style="font-size:11px;color:#444;margin-top:2px">Free plan limits to 3 per day</div>
                </div>
            </div>
            <div style="display:flex;align-items:flex-start;gap:12px;padding:12px 0;border-bottom:1px solid #151515">
                <div style="color:#4ade80;font-size:14px;flex-shrink:0;margin-top:1px">✓</div>
                <div>
                    <div style="font-size:13px;color:#ccc;font-weight:500">Smarter AI in deeper Pidgin 🤖</div>
                    <div style="font-size:11px;color:#444;margin-top:2px">More personalised feedback</div>
                </div>
            </div>
            <div style="display:flex;align-items:flex-start;gap:12px;padding:12px 0;border-bottom:1px solid #151515">
                <div style="color:#4ade80;font-size:14px;flex-shrink:0;margin-top:1px">✓</div>
                <div>
                    <div style="font-size:13px;color:#ccc;font-weight:500">Streak Saver — Abeg Pass 🙏</div>
                    <div style="font-size:11px;color:#444;margin-top:2px">3 freezes per month</div>
                </div>
            </div>
            <div style="display:flex;align-items:flex-start;gap:12px;padding:12px 0;border-bottom:1px solid #151515">
                <div style="color:#4ade80;font-size:14px;flex-shrink:0;margin-top:1px">✓</div>
                <div>
                    <div style="font-size:13px;color:#ccc;font-weight:500">No ads, clean experience</div>
                    <div style="font-size:11px;color:#444;margin-top:2px">Pure focus, no distractions</div>
                </div>
            </div>
            <div style="display:flex;align-items:flex-start;gap:12px;padding:12px 0">
                <div style="color:#4ade80;font-size:14px;flex-shrink:0;margin-top:1px">✓</div>
                <div>
                    <div style="font-size:13px;color:#ccc;font-weight:500">Priority in community feed 🏆</div>
                    <div style="font-size:11px;color:#444;margin-top:2px">Your wins reach more people</div>
                </div>
            </div>
        </div>

        {{-- Pricing --}}
        <div style="text-align:center;margin-bottom:16px">
            <div style="font-size:32px;font-weight:700;color:#fff;letter-spacing:-1px">₦2,500<span style="font-size:14px;color:#444;font-weight:400">/month</span></div>
            <div style="font-size:11px;color:#4ade80;margin-top:4px">or ₦24,000/year — save 20%!</div>
        </div>

        {{-- Plan Toggle --}}
        <div style="display:flex;gap:8px;margin-bottom:8px">
            <div id="monthlyPlan" class="plan-card active" onclick="selectPlan('monthly', 2500)" style="flex:1;background:#0b1a10;border:2px solid #1a3a22;border-radius:12px;padding:8px;text-align:center;cursor:pointer">
                <div style="font-size:11px;color:#4ade80;font-weight:600">Monthly</div>
                <div style="font-size:10px;color:#2a5a35">₦2,500</div>
            </div>
            <div id="yearlyPlan" class="plan-card" onclick="selectPlan('yearly', 24000)" style="flex:1;background:#161616;border:1px solid #1e1e1e;border-radius:12px;padding:8px;text-align:center;cursor:pointer">
                <div style="font-size:11px;color:#888;font-weight:600">Yearly</div>
                <div style="font-size:10px;color:#444">₦24,000</div>
            </div>
        </div>

        {{-- CTA --}}
        <form action="{{ route('subscription.checkout') }}" method="POST">
            @csrf
            <input type="hidden" name="plan" id="selectedPlan" value="monthly">
            <button type="submit" class="btn btn-green" style="margin-bottom:6px;font-size:14px;width:100%">Pay with Paystack 💳</button>
        </form>
        <div style="text-align:center;font-size:10px;color:#333;margin-bottom:6px">Secure payment · Cancel anytime</div>
        <a href="{{ url('/profile') }}" style="display:block;text-align:center;font-size:11px;color:#444;cursor:pointer;padding:8px;text-decoration:none">Maybe later</a>
    </div>
</div>

<script>
function selectPlan(plan, price) {
    document.getElementById('selectedPlan').value = plan;
    
    // UI toggle
    const m = document.getElementById('monthlyPlan');
    const y = document.getElementById('yearlyPlan');
    
    if (plan === 'monthly') {
        m.style.background = '#0b1a10';
        m.style.borderColor = '#1a3a22';
        m.style.borderWidth = '2px';
        m.querySelector('div').style.color = '#4ade80';
        
        y.style.background = '#161616';
        y.style.borderColor = '#1e1e1e';
        y.style.borderWidth = '1px';
        y.querySelector('div').style.color = '#888';
    } else {
        y.style.background = '#0b1a10';
        y.style.borderColor = '#1a3a22';
        y.style.borderWidth = '2px';
        y.querySelector('div').style.color = '#4ade80';
        
        m.style.background = '#161616';
        m.style.borderColor = '#1e1e1e';
        m.style.borderWidth = '1px';
        m.querySelector('div').style.color = '#888';
    }
}
</script>
@endsection
