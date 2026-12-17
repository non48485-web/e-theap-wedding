@extends('layouts.app')

@section('title', $event->title_km . ' • ' . $event->groom_name . ' & ' . $event->bride_name)

@section('content')
    @include('invitations.partials.invitation-core', [
        'theme' => [
            'emblem' => '✧',
            'outer_bg' => 'bg-[#4E1F16]',
            'frame_bg' => 'bg-[#FCF5EE]',
            'frame_text' => 'text-[#522118]',
            'cover_bg' => 'bg-gradient-to-b from-[#8C3B2B] via-[#A34936] to-[#63261A]',
            'cover_text' => 'text-orange-50',
            'cover_title' => 'text-[#FBE6C2]',
            'cover_accent' => 'text-amber-200',
            'cover_border' => 'border-amber-200/60',
            'cover_inner_border' => 'border-amber-200/30',
            'guest_box' => 'bg-black/20 border-amber-200/50 text-white',
            'open_btn' => 'bg-white text-[#702A1D] hover:bg-orange-50',
            'floating_btn' => 'bg-[#8C3B2B] text-amber-100 border-amber-200/60',
            'lang_pill_wrap' => 'bg-white/95 border-orange-200',
            'lang_pill_active' => 'bg-[#8C3B2B] text-white',
            'lang_pill_idle' => 'text-[#8C3B2B]',
            'card_bg' => 'bg-white',
            'card_border' => 'border-orange-200/80',
            'soft_box' => 'bg-[#FDF6EE] border-orange-200/70',
            'heading_text' => 'text-[#702A1D]',
            'accent_text' => 'text-[#B5653B]',
            'divider_line' => 'bg-orange-300',
            'timeline_line' => 'before:bg-orange-200',
            'timeline_dot' => 'bg-[#8C3B2B] border-amber-200',
            'badge' => 'bg-orange-100 text-[#702A1D]',
            'primary_btn' => 'bg-[#8C3B2B] hover:bg-[#63261A] text-white border-[#8C3B2B]',
            'input_style' => 'bg-white border-orange-200 text-stone-900 focus:border-[#8C3B2B]',
        ],
    ])
@endsection
