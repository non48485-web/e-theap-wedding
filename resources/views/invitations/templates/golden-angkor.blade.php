@extends('layouts.app')

@section('title', $event->title_km . ' • ' . $event->groom_name . ' & ' . $event->bride_name)

@section('content')
    @include('invitations.partials.invitation-core', [
        'theme' => [
            'outer_bg' => 'bg-black',
            'frame_bg' => 'bg-[#131117]',
            'frame_text' => 'text-[#F6EBD2]',
            'cover_bg' => 'bg-gradient-to-b from-[#17131D] via-[#211B29] to-[#0D0B10]',
            'cover_text' => 'text-amber-50',
            'cover_title' => 'text-[#FBE6A2]',
            'cover_accent' => 'text-[#D7A93E]',
            'cover_border' => 'border-[#D7A93E]/60',
            'cover_inner_border' => 'border-[#D7A93E]/25',
            'guest_box' => 'bg-[#261F30]/90 border-[#D7A93E]/50 text-[#FFF7DE]',
            'open_btn' => 'khmer-gold-gradient text-[#17131D]',
            'floating_btn' => 'bg-[#221C29] text-[#FBE6A2] border-[#D7A93E]/60',
            'lang_pill_wrap' => 'bg-[#221C29]/95 border-[#D7A93E]/50',
            'lang_pill_active' => 'bg-[#D7A93E] text-[#17131D]',
            'lang_pill_idle' => 'text-[#FBE6A2]',
            'card_bg' => 'bg-[#1C1823]',
            'card_border' => 'border-[#D7A93E]/35',
            'soft_box' => 'bg-[#25202E] border-[#D7A93E]/25',
            'heading_text' => 'text-[#FBE6A2]',
            'accent_text' => 'text-[#D7A93E]',
            'divider_line' => 'bg-[#D7A93E]/60',
            'timeline_line' => 'before:bg-[#D7A93E]/40',
            'timeline_dot' => 'bg-[#D7A93E] border-[#17131D]',
            'badge' => 'bg-[#D7A93E]/20 text-[#FBE6A2]',
            'primary_btn' => 'khmer-gold-gradient text-[#17131D] border-[#D7A93E]',
            'input_style' => 'bg-[#131117] border-[#D7A93E]/40 text-amber-50 focus:border-[#FBE6A2]',
        ],
    ])
@endsection
