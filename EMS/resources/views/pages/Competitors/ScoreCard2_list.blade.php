@extends('layouts.app')

@push('css')
<style>
    .art-scorecard {
        --score-ink: #12355b;
        --score-accent: #176b87;
        --score-border: #dce7ee;
        max-width: 1380px;
        padding: 28px 24px 56px;
        background:
            radial-gradient(circle at 85% 4%, rgba(32, 163, 158, .07), transparent 24rem),
            linear-gradient(180deg, #f4f8fa 0%, #f8fafb 100%);
    }

    .scorecard-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 28px;
    }

    .scorecard-back {
        min-height: 42px;
        border: 1px solid #176b87;
        color: #fff;
        background: #176b87;
    }

    .scorecard-back:hover {
        border-color: #12355b;
        color: #fff;
        background: #12355b;
    }

    .scorecard-year {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #66788a;
        font-size: 13px;
        font-weight: 700;
    }

    .scorecard-year select {
        width: 140px;
        min-height: 42px;
        border-color: var(--score-border);
        border-radius: 9px;
        background: #fff;
    }

    .scorecard-heading {
        margin: 0 auto 30px;
        text-align: center;
    }

    .scorecard-heading .eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 9px;
        color: var(--score-accent);
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .scorecard-heading h1 {
        margin: 0;
        color: var(--score-ink);
        font-size: clamp(28px, 3.2vw, 40px);
        font-weight: 750;
        letter-spacing: -.04em;
    }

    .scorecard-heading h2 {
        margin: 7px 0 0;
        color: #66788a;
        font-size: 18px;
        font-weight: 600;
    }

    .podium-row {
        row-gap: 16px;
        margin-bottom: 22px;
    }

    .winner-card {
        position: relative;
        width: 100%;
        min-height: 170px;
        height: 100%;
        overflow: hidden;
        border: 1px solid transparent;
        border-radius: 16px;
        padding: 22px;
        color: #fff;
        box-shadow: 0 10px 26px rgba(22, 52, 75, .12);
        transition: transform .22s ease, box-shadow .22s ease;
    }

    .winner-card::after {
        position: absolute;
        right: -25px;
        bottom: -48px;
        width: 135px;
        height: 135px;
        border: 20px solid rgba(255, 255, 255, .12);
        border-radius: 50%;
        content: "";
        pointer-events: none;
    }

    .winner-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 34px rgba(22, 52, 75, .16);
    }

    .first-place {
        border-color: rgba(37, 99, 235, .35);
        background: linear-gradient(135deg, #12355b, #2563eb);
    }

    .second-place {
        border-color: rgba(20, 184, 166, .35);
        background: linear-gradient(135deg, #0f766e, #14b8a6);
    }

    .third-place {
        border-color: rgba(56, 189, 248, .4);
        background: linear-gradient(135deg, #0e7490, #0284c7);
    }

    .position-top-right {
        position: absolute;
        top: 18px;
        right: 18px;
        z-index: 1;
        display: grid;
        min-width: 52px;
        height: 52px;
        place-items: center;
        border-radius: 50%;
        color: #12355b;
        background: rgba(255, 255, 255, .9);
        font-size: 14px;
        font-weight: 800;
        box-shadow: 0 6px 16px rgba(18, 53, 91, .12);
    }

    .card-content {
        position: relative;
        z-index: 1;
        max-width: calc(100% - 58px);
        text-align: left;
    }

    .card-content h5 {
        margin: 0 0 6px;
        color: inherit;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
        opacity: .78;
    }

    .card-content p {
        margin: 4px 0;
        font-size: 14px;
    }

    .card-content p:first-of-type {
        margin-bottom: 14px;
        font-size: 19px;
        font-weight: 750;
    }

    .participants-card {
        overflow: hidden;
        border: 1px solid var(--score-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 8px 24px rgba(31, 63, 87, .07);
    }

    #participantsTable {
        margin: 0;
        font-size: 13px;
    }

    #participantsTable thead th {
        padding: 14px 12px;
        border-bottom: 0;
        color: #35566d;
        background: #eef5f9;
        text-transform: uppercase;
        letter-spacing: .04em;
        white-space: nowrap;
    }

    #participantsTable tbody td {
        padding: 13px 12px;
        vertical-align: middle;
    }

    #participantsTable tbody tr:hover {
        background: #f3f8fb;
    }

    #participantsTable tbody tr:last-child td {
        border-bottom: 0;
    }

    .scorecard-empty {
        padding: 42px 16px !important;
        color: #66788a;
    }

    @media (max-width: 767.98px) {
        .art-scorecard {
            padding: 20px 14px 40px;
        }

        .scorecard-toolbar {
            margin-bottom: 22px;
        }

        .scorecard-year {
            align-items: flex-end;
            flex-direction: column;
            gap: 5px;
        }

        .scorecard-year select {
            width: 120px;
        }

        .winner-card {
            min-height: 155px;
        }
    }
</style>
@endpush

@section('content')
<div class="container art-scorecard my-4">
    <div class="scorecard-toolbar">
        <a href="{{ route('artcompetitors.index') }}" class="btn scorecard-back">
            <i class='bx bx-arrow-back' aria-hidden="true"></i> Back
        </a>

        <label class="scorecard-year" for="yearFilter">
            <span>Competition year</span>
            <select id="yearFilter" class="form-select form-select-sm">
                <option value="">Year</option>
                @for ($y = 2025; $y <= date('Y') + 5; $y++)
                    <option value="{{ $y }}" {{ $y == $defaultYear ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
        </label>
    </div>

    <header class="scorecard-heading">
        <div class="eyebrow"><i class='bx bx-award' aria-hidden="true"></i> Competition results</div>
        <h1>Art Competition</h1>
        <h2>Score Card</h2>
    </header>

    <div class="row text-center podium-row">
        <div class="col-md-4 mb-3">
            <div class="winner-card first-place">
                <div class="position-top-right">1st</div>
                <div class="card-content" id="firstPlaceCard">
                    <h5>Name</h5>
                    <p>{{ $firstPlace->Name ?? '---' }}</p>
                    <p><strong>Prize Amount:</strong> {{ $firstPlace->Prize ?? '---' }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="winner-card second-place">
                <div class="position-top-right">2nd</div>
                <div class="card-content" id="secondPlaceCard">
                    <h5>Name</h5>
                    <p>{{ $secondPlace->Name ?? '---' }}</p>
                    <p><strong>Prize Amount:</strong> {{ $secondPlace->Prize ?? '---' }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="winner-card third-place">
                <div class="position-top-right">3rd</div>
                <div class="card-content" id="thirdPlaceCard">
                    <h5>Name</h5>
                    <p>{{ $thirdPlace->Name ?? '---' }}</p>
                    <p><strong>Prize Amount:</strong> {{ $thirdPlace->Prize ?? '---' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="participants-card">
        <div class="table-responsive">
            <table class="table table-bordered text-center" id="participantsTable">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Place</th>
                        <th>Prize</th>
                        <th>Incharge</th>
                        <th>Year</th>
                        <th>Certificate Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($participants as $participant)
                    <tr>
                        <td>{{ $participant->Name }}</td>
                        <td>{{ $participant->Place }}</td>
                        <td>{{ $participant->Prize }}</td>
                        <td>{{ $participant->Incharge }}</td>
                        <td>{{ $participant->Year }}</td>
                        <td>{{ $participant->certificate_status }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td class="scorecard-empty" colspan="6">No participants found for this year.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
    $(document).ready(function() {
        $('#yearFilter').change(function() {
            let year = $(this).val();

            $.ajax({
                url: "{{ route('scorecard2.filter') }}",
                type: 'GET',
                data: { year: year },
                success: function(data) {
                    $('#firstPlaceCard').html(`
                        <h5>Name</h5>
                        <p>${data.firstPlace ? data.firstPlace.Name : '---'}</p>
                        <p><strong>Prize Amount:</strong> ${data.firstPlace ? data.firstPlace.Prize : '---'}</p>
                    `);

                    $('#secondPlaceCard').html(`
                        <h5>Name</h5>
                        <p>${data.secondPlace ? data.secondPlace.Name : '---'}</p>
                        <p><strong>Prize Amount:</strong> ${data.secondPlace ? data.secondPlace.Prize : '---'}</p>
                    `);

                    $('#thirdPlaceCard').html(`
                        <h5>Name</h5>
                        <p>${data.thirdPlace ? data.thirdPlace.Name : '---'}</p>
                        <p><strong>Prize Amount:</strong> ${data.thirdPlace ? data.thirdPlace.Prize : '---'}</p>
                    `);

                    let tbody = '';
                    if (!data.participants || data.participants.length === 0) {
                        tbody = '<tr><td class="scorecard-empty" colspan="6">No participants found for this year.</td></tr>';
                    } else {
                        data.participants.forEach(function(p) {
                            tbody += `<tr>
                                <td>${p.Name}</td>
                                <td>${p.Place}</td>
                                <td>${p.Prize}</td>
                                <td>${p.Incharge}</td>
                                <td>${p.Year}</td>
                                <td>${p.certificate_status}</td>
                            </tr>`;
                        });
                    }
                    $('#participantsTable tbody').html(tbody);
                },
                error: function() {
                    alert('Failed to fetch data for the selected year.');
                }
            });
        });
    });
</script>
@endpush
