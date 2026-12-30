{{-- ===== Overview of B.C. Public School Data: topic selector + Power BI reports =====
     Included by: resources/views/pages/index.blade.php, resources/views/errors/404.blade.php
     Styles: www/css/about-this-website.css
     To add or change a topic, edit $overviewTopics. The first topic is shown on page load;
     the other reports only load when they are selected. --}}
@php
    $overviewTopics = [
        [
            'id' => 'enrollment-info',
            'label' => 'Enrolment',
            'url' => 'https://app.powerbi.com/view?r=eyJrIjoiYmE1NmU4NzAtZjBiZS00YjY4LTk2M2MtNjg1M2E3ODk4MzM4IiwidCI6IjZmZGI1MjAwLTNkMGQtNGE4YS1iMDM2LWQzNjg1ZTM1OWFkYyJ9&pageName=aabfe22793c0c6deec19',
        ],
        [
            'id' => 'completion-rate',
            'label' => 'Completion Rate',
            'url' => 'https://app.powerbi.com/view?r=eyJrIjoiNGViYWZhM2UtNDE5My00NTc2LThkMzEtOTlmMTkxMThhMmZjIiwidCI6IjZmZGI1MjAwLTNkMGQtNGE4YS1iMDM2LWQzNjg1ZTM1OWFkYyJ9&pageName=bb597b00d8e7047e2da5',
        ],
        [
            'id' => 'grade-4-7-fsa',
            'label' => 'Foundation Skills Assessment',
            'url' => 'https://app.powerbi.com/view?r=eyJrIjoiZTY5YTdlNDEtNThhNy00NjkzLWJhNTUtNzI5YzM3MDJmMjk1IiwidCI6IjZmZGI1MjAwLTNkMGQtNGE4YS1iMDM2LWQzNjg1ZTM1OWFkYyJ9&pageName=bb597b00d8e7047e2da5',
        ],
        [
            'id' => 'provincial-assessments',
            'label' => 'Graduation Assessment',
            'url' => 'https://app.powerbi.com/view?r=eyJrIjoiYzUyMDc1NzYtMTc1My00OThhLTgzNTQtMTYwODRkMDgyNTNmIiwidCI6IjZmZGI1MjAwLTNkMGQtNGE4YS1iMDM2LWQzNjg1ZTM1OWFkYyJ9&pageName=bb597b00d8e7047e2da5',
        ],
        [
            'id' => 'students-satisfaction-survey',
            'label' => 'Student Learning Survey',
            'url' => 'https://app.powerbi.com/view?r=eyJrIjoiZDRlNDI3MjUtNzAzNi00ODMzLThlMzItNDI3YTkzYzFiOTdjIiwidCI6IjZmZGI1MjAwLTNkMGQtNGE4YS1iMDM2LWQzNjg1ZTM1OWFkYyJ9&pageName=273ed8910ac4fb02cf0b',
        ],
    ];
@endphp
<link href="/css/about-this-website.css" rel="stylesheet" type="text/css">

<section id="about" class="data-overview-section" aria-labelledby="dashboard">
    <div class="container">
        <h2 id="dashboard" class="data-overview-title"><span class="heading-highlight">Overview of B.C. Public School Data</span></h2>

        <div class="data-overview-layout">
            <!-- Topic selector -->
            <fieldset class="data-overview-topics">
                <legend class="data-overview-legend">Choose a topic</legend>
                <div class="data-overview-options">
                    @foreach($overviewTopics as $index => $topic)
                        <div class="data-overview-option">
                            <input type="radio" name="data-overview-topic" autocomplete="off"
                                   id="{{ $topic['id'] }}-check"
                                   value="{{ $topic['id'] }}"
                                   {{ $index === 0 ? 'checked' : '' }}>
                            <label for="{{ $topic['id'] }}-check">{{ $topic['label'] }}</label>
                        </div>
                    @endforeach
                </div>
            </fieldset>

            <!-- Reports -->
            <div class="data-overview-card">
                <p class="data-overview-hint">Scroll sideways to see the full chart.</p>
                @foreach($overviewTopics as $index => $topic)
                    <div id="{{ $topic['id'] }}" class="data-overview-panel" role="region" tabindex="0"
                         aria-label="{{ $topic['label'] }} chart" {{ $index === 0 ? '' : 'hidden' }}>
                        <div class="data-overview-crop">
                            <iframe class="data-overview-iframe"
                                    title="{{ $topic['label'] }} report"
                                    {{ $index === 0 ? 'src' : 'data-src' }}="{{ $topic['url'] }}"></iframe>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <a class="search-btn-blue" href="/reporting">LEARN MORE +</a>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var section = document.getElementById('about');
        var panels  = section.querySelectorAll('.data-overview-panel');

        section.querySelectorAll('input[name="data-overview-topic"]').forEach(function (radio) {
            radio.addEventListener('change', function () {
                panels.forEach(function (panel) {
                    panel.hidden = panel.id !== radio.value;
                });

                // Load the report the first time its topic is selected
                var iframe = document.getElementById(radio.value).querySelector('iframe');
                if (!iframe.src) {
                    iframe.src = iframe.getAttribute('data-src');
                }
            });
        });
    });
</script>
