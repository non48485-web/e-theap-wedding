@extends('layouts.app')

@section('title', $event->title_km . ' • ' . $event->groom_name . ' & ' . $event->bride_name)

@section('content')
    @include('invitations.partials.invitation-core', [
        'theme' => [
            'emblem' => '🕯️',
            'outer_bg' => 'bg-[#4E2A04]',
            'frame_bg' => 'bg-[#FCF7EB]',
            'frame_text' => 'text-[#522B05]',
            'cover_bg' => 'bg-gradient-to-b from-[#8A4B08] via-[#A35B0E] to-[#613405]',
            'cover_text' => 'text-amber-50',
            'cover_title' => 'text-[#FFE9B0]',
            'cover_accent' => 'text-amber-200',
            'cover_border' => 'border-amber-200/60',
            'cover_inner_border' => 'border-amber-200/30',
            'guest_box' => 'bg-black/20 border-amber-200/50 text-white',
            'open_btn' => 'bg-white text-[#6E3904] hover:bg-amber-50',
            'floating_btn' => 'bg-[#8A4B08] text-amber-100 border-amber-200/60',
            'lang_pill_wrap' => 'bg-white/95 border-amber-300',
            'lang_pill_active' => 'bg-[#8A4B08] text-white',
            'lang_pill_idle' => 'text-[#8A4B08]',
            'card_bg' => 'bg-white',
            'card_border' => 'border-amber-300/70',
            'soft_box' => 'bg-[#FDF8EC] border-amber-200',
            'heading_text' => 'text-[#6E3904]',
            'accent_text' => 'text-[#B56E16]',
            'divider_line' => 'bg-amber-400/70',
            'timeline_line' => 'before:bg-amber-300',
            'timeline_dot' => 'bg-[#8A4B08] border-amber-300',
            'badge' => 'bg-amber-100 text-[#6E3904]',
            'primary_btn' => 'bg-[#8A4B08] hover:bg-[#613405] text-white border-[#8A4B08]',
            'input_style' => 'bg-white border-amber-300 text-stone-900 focus:border-[#8A4B08]',
        ],
    ])
@endsection
