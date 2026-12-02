@extends('layouts.app')

@section('title', 'Bioinstspan Biology Institute')
@section('meta_description', 'Bioinstspan Biology Institute unifies admissions intake, math and literacy coaching, homework labs, and parent reviews on one ERP — so session notes and tuition lines stop living in separate inboxes.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Bioinstspan<br>Biology Institute</h1>
        <p>Bioinstspan Biology Institute unifies admissions intake, math and literacy coaching, homework labs, and parent reviews on one ERP — so session notes and tuition lines stop living in separate inboxes.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a skills check</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse biology institute programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Bioinstspan offers Cell Biology Skills Diagnostic, Quantitative Biology Coaching, Scientific Literacy Block, Bungtown Road Study Lab, Biology Learner Cohort, and Faculty Progress Review across Cold Spring Harbor, Huntington, Oyster Bay, Glen Cove & Long Island North Shore.</p>
        <div class="grid-3">
            @foreach([
                ['cell-biology-skills-diagnostic','Cell Biology Skills Diagnostic','Baselines that shape the plan.','https://images.unsplash.com/photo-1532187860-7ed290026ec6?auto=format&fit=crop&w=1600&q=80'],
                ['quantitative-biology-coaching','Quantitative Biology Coaching','Gap-focused grade-band coaching.','https://images.unsplash.com/photo-1582719478250-c89cae1dc37b?auto=format&fit=crop&w=1600&q=80'],
                ['bungtown-road-study-lab','Bungtown Road Study Lab','After-school focus with notes.','https://images.unsplash.com/photo-1576086218329-6ab87259f2b5?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Glen Cove families choose Bioinstspan</h2>
        <p class="lede">A biology institute that treats diagnostics, weekly sessions, and teacher notes as one plan — not a stack of worksheets.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Skills-first intake</h3>
                <p>We map gaps before packing a calendar so hours hit what actually moves grades.</p>
            </div>
            <div class="panel">
                <h3>Notes teachers can use</h3>
                <p>Session summaries stay on the learner record for parents and school teams.</p>
            </div>
            <div class="panel">
                <h3>ERP-run caseloads</h3>
                <p>Appointments, materials, and invoices stay synchronized for front desk and tutors.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Bioinstspan ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>68</strong> Active learners</div>
                    <div class="metric"><strong>$112k</strong> Pipeline</div>
                    <div class="metric"><strong>24</strong> Slots open</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
