@extends('layouts.app')

@section('title', $event->title_km . ' • ' . $event->groom_name . ' & ' . $event->bride_name)

@section('content')
    @include('invitations.partials.invitation-core', [
        'theme' => [
            'emblem' => '囍',
            'outer_bg' => 'bg-[#3A0608]',
            'frame_bg' => 'bg-[#FFF6F2]',
            'frame_text' => 'text-[#4F0C0F]',
            'cover_bg' => 'bg-gradient-to-b from-[#9E1B1E] via-[#B32125] to-[#690B10]',
            'cover_text' => 'text-amber-50',
            'cover_title' => 'text-[#FBE4A0]',
            'cover_accent' => 'text-[#F4D078]',
            'cover_border' => 'border-[#F4D078]/70',
            'cover_inner_border' => 'border-[#F4D078]/35',
            'guest_box' => 'bg-black/25 border-[#F4D078]/60 text-white',
            'open_btn' => 'khmer-gold-gradient text-[#690B10]',
            'floating_btn' => 'bg-[#9E1B1E] text-[#FBE4A0] border-[#F4D078]/60',
            'lang_pill_wrap' => 'bg-[#8A1418]/95 border-[#F4D078]/60',
            'lang_pill_active' => 'bg-[#F4D078] text-[#690B10]',
            'lang_pill_idle' => 'text-amber-100',
            'card_bg' => 'bg-white',
            'card_border' => 'border-red-200',
            'soft_box' => 'bg-[#FFF6F2] border-red-200/80',
            'heading_text' => 'text-[#9E1B1E]',
            'accent_text' => 'text-[#B57B14]',
            'divider_line' => 'bg-[#F4D078]',
            'timeline_line' => 'before:bg-red-200',
            'timeline_dot' => 'bg-[#9E1B1E] border-[#F4D078]',
            'badge' => 'bg-red-100 text-[#9E1B1E]',
            'primary_btn' => 'bg-[#9E1B1E] hover:bg-[#7A1215] text-[#FBE4A0] border-[#9E1B1E]',
            'input_style' => 'bg-white border-red-200 text-stone-900 focus:border-[#9E1B1E]',
        ],
    ])
@endsection
