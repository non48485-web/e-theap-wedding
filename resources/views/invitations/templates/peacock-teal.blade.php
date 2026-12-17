@extends('layouts.app')

@section('title', $event->title_km . ' • ' . $event->groom_name . ' & ' . $event->bride_name)

@section('content')
    @include('invitations.partials.invitation-core', [
        'theme' => [
            'emblem' => '🌿',
            'outer_bg' => 'bg-[#062C30]',
            'frame_bg' => 'bg-[#F1F9F9]',
            'frame_text' => 'text-[#0B3D42]',
            'cover_bg' => 'bg-gradient-to-b from-[#094349] via-[#0F626A] to-[#063136]',
            'cover_text' => 'text-teal-50',
            'cover_title' => 'text-[#F9E5A8]',
            'cover_accent' => 'text-[#E9C87B]',
            'cover_border' => 'border-[#E9C87B]/60',
            'cover_inner_border' => 'border-teal-200/30',
            'guest_box' => 'bg-white/10 border-[#E9C87B]/50 text-white',
            'open_btn' => 'khmer-gold-gradient text-[#063136]',
            'floating_btn' => 'bg-[#0F626A] text-[#F9E5A8] border-[#E9C87B]/60',
            'lang_pill_wrap' => 'bg-white/95 border-teal-200',
            'lang_pill_active' => 'bg-[#0F626A] text-white',
            'lang_pill_idle' => 'text-[#0F626A]',
            'card_bg' => 'bg-white',
            'card_border' => 'border-teal-200/80',
            'soft_box' => 'bg-[#F0FAFA] border-teal-200/70',
            'heading_text' => 'text-[#0F626A]',
            'accent_text' => 'text-[#9E7822]',
            'divider_line' => 'bg-[#E9C87B]/70',
            'timeline_line' => 'before:bg-teal-200',
            'timeline_dot' => 'bg-[#0F626A] border-[#E9C87B]',
            'badge' => 'bg-teal-100 text-[#0F626A]',
            'primary_btn' => 'bg-[#0F626A] hover:bg-[#094349] text-white border-[#0F626A]',
            'input_style' => 'bg-white border-teal-200 text-slate-900 focus:border-[#0F626A]',
        ],
    ])
@endsection
