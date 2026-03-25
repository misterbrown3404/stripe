@extends('layouts.app')
@section('title', 'StreakVibe — Log Your Win')
@section('hide_nav', 'true')

@section('content')
<div class="log-screen">
    <div class="log-header">
        <div style="font-size:15px;font-weight:600;color:#fff">Log today's win 🏆</div>
        <a href="{{ url('/home') }}" style="font-size:13px;color:#444;cursor:pointer;text-decoration:none">Cancel</a>
    </div>

    <div class="screen-content" style="padding:16px 20px">
        <form action="{{ route('logwin.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            {{-- Selected Task --}}
            @php 
                $taskId = request('task');
                $selectedTask = $taskId ? \App\Models\Task::find($taskId) : null;
            @endphp
            <div class="card-sm" style="display:flex;align-items:center;gap:10px;margin-bottom:14px">
                <span style="font-size:18px">
                    @if($selectedTask)
                        @if($selectedTask->category == 'Coding') 💻
                        @elseif($selectedTask->category == 'Finance') 📊
                        @elseif($selectedTask->category == 'Network') 🎯
                        @elseif($selectedTask->category == 'Design') 🎨
                        @elseif($selectedTask->category == 'Learning') 📖
                        @elseif($selectedTask->category == 'Business') 💼
                        @else ✨ @endif
                    @else 🏆 @endif
                </span>
                <span style="font-size:12px;color:#aaa">{{ $selectedTask->title ?? 'Log today\'s custom win' }}</span>
                <a href="{{ route('tasks') }}" style="font-size:11px;color:#4ade80;margin-left:auto;cursor:pointer;text-decoration:none">change</a>
            </div>

            {{-- Notes --}}
            <textarea name="task_text" class="textarea" rows="2" placeholder="What did you accomplish?" style="margin-bottom:10px">{{ $selectedTask->title ?? '' }}</textarea>
            <textarea name="note" class="textarea" rows="3" placeholder="Add more details or a note..."></textarea>

            {{-- Proof Upload --}}
            <input type="file" name="proof" id="proofInput" style="display:none" onchange="updateProofLabel(this)">
            <div onclick="document.getElementById('proofInput').click()" style="background:#161616;border:1px dashed #222;border-radius:14px;padding:16px;text-align:center;margin-bottom:14px;cursor:pointer">
                <div style="font-size:20px;margin-bottom:4px">📸</div>
                <div id="proofLabel" style="font-size:11px;color:#444">Upload proof (Image / Video)</div>
            </div>

            <script>
            function updateProofLabel(input) {
                if (input.files && input.files[0]) {
                    document.getElementById('proofLabel').innerText = "Selected: " + input.files[0].name;
                    document.getElementById('proofLabel').style.color = "#4ade80";
                }
            }
            </script>

            {{-- AI Feedback --}}
            <div class="ai-feedback" style="margin-bottom:14px">
                <div class="ai-tag">🤖 AI Feedback</div>
                <div class="ai-msg">{{ $feedback }}</div>
                <div class="pts-badge">+10 points will be added</div>
            </div>

            {{-- Action Buttons --}}
            <button type="submit" class="btn btn-green" style="margin-bottom:8px;width:100%">Post & Save 🚀</button>
            <a href="{{ route('home') }}" class="btn btn-outline" style="text-decoration:none;display:block;text-align:center">Cancel</a>
        </form>
    </div>
</div>
@endsection
