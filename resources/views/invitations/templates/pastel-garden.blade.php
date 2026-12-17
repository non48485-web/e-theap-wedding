@extends('layouts.app')

@section('title', $event->title_km . ' • ' . $event->groom_name . ' & ' . $event->bride_name)

@section('content')
    @include('invitations.partials.invitation-core', [
        'theme' => [
            'emblem' => '🌸',
            'outer_bg' => 'bg-[#2B2344]',
            'frame_bg' => 'bg-[#F7F5FC]',
            'frame_text' => 'text-[#31274F]',
            'cover_bg' => 'bg-gradient-to-b from-[#52437B] via-[#655496] to-[#3B2E5C]',
            'cover_text' => 'text-purple-50',
            'cover_title' => 'text-[#F6E8B8]',
            'cover_accent' => 'text-purple-200',
            'cover_border' => 'border-purple-200/60',
            'cover_inner_border' => 'border-purple-200/30',
            'guest_box' => 'bg-white/15 border-purple-200/50 text-white',
            'open_btn' => 'bg-white text-[#413266] hover:bg-purple-50',
            'floating_btn' => 'bg-[#52437B] text-white border-purple-200/60',
            'lang_pill_wrap' => 'bg-white/95 border-purple-200',
            'lang_pill_active' => 'bg-[#52437B] text-white',
            'lang_pill_idle' => 'text-[#52437B]',
            'card_bg' => 'bg-white',
            'card_border' => 'border-purple-200/80',
            'soft_box' => 'bg-[#F6F3FC] border-purple-200/70',
            'heading_text' => 'text-[#413266]',
            'accent_text' => 'text-[#7564A3]',
            'divider_line' => 'bg-purple-300',
            'timeline_line' => 'before:bg-purple-200',
            'timeline_dot' => 'bg-[#52437B] border-purple-200',
            'badge' => 'bg-purple-100 text-[#413266]',
            'primary_btn' => 'bg-[#52437B] hover:bg-[#3B2E5C] text-white border-[#52437B]',
            'input_style' => 'bg-white border-purple-200 text-slate-900 focus:border-[#52437B]',
        ],
    ])
@endsection
