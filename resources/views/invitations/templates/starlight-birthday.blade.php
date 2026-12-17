@extends('layouts.app')

@section('title', $event->title_km . ' • ' . $event->groom_name . ' & ' . $event->bride_name)

@section('content')
    @include('invitations.partials.invitation-core', [
        'theme' => [
            'emblem' => '✨',
            'outer_bg' => 'bg-[#0F0D29]',
            'frame_bg' => 'bg-[#17143B]',
            'frame_text' => 'text-indigo-50',
            'cover_bg' => 'bg-gradient-to-b from-[#1A1645] via-[#262059] to-[#110E30]',
            'cover_text' => 'text-indigo-50',
            'cover_title' => 'text-[#FFEAA3]',
            'cover_accent' => 'text-[#F9D67A]',
            'cover_border' => 'border-[#F9D67A]/60',
            'cover_inner_border' => 'border-indigo-300/30',
            'guest_box' => 'bg-white/10 border-[#F9D67A]/50 text-white',
            'open_btn' => 'khmer-gold-gradient text-[#17143B]',
            'floating_btn' => 'bg-[#262059] text-[#FFEAA3] border-[#F9D67A]/60',
            'lang_pill_wrap' => 'bg-[#262059]/95 border-[#F9D67A]/50',
            'lang_pill_active' => 'bg-[#F9D67A] text-[#17143B]',
            'lang_pill_idle' => 'text-indigo-100',
            'card_bg' => 'bg-[#201B4D]',
            'card_border' => 'border-indigo-400/30',
            'soft_box' => 'bg-[#2A2461] border-indigo-400/25',
            'heading_text' => 'text-[#FFEAA3]',
            'accent_text' => 'text-[#F9D67A]',
            'divider_line' => 'bg-[#F9D67A]/60',
            'timeline_line' => 'before:bg-indigo-400/40',
            'timeline_dot' => 'bg-[#F9D67A] border-[#17143B]',
            'badge' => 'bg-[#F9D67A]/20 text-[#FFEAA3]',
            'primary_btn' => 'khmer-gold-gradient text-[#17143B] border-[#F9D67A]',
            'input_style' => 'bg-[#17143B] border-indigo-400/40 text-white focus:border-[#F9D67A]',
        ],
    ])
@endsection
