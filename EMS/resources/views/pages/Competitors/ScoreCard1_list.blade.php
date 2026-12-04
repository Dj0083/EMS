@extends('layouts.app')

@push('css')
<style>
    .scorecard-page {
        --score-ink: #12355b;
        --score-accent: #176b87;
        --score-border: #d8e6ef;
        --score-soft: #eef5f9;
        max-width: 1380px;
        padding: 28px 24px 56px;
        background: linear-gradient(180deg, rgba(225, 239, 247, .7), rgba(244, 247, 250, 0) 440px);
    }

    .scorecard-back {
        border-color: #176b87;
        color: #fff;
        background: #176b87;
    }

    .scorecard-back:hover {
        border-color: #12355b;
        color: #fff;
        background: #12355b;
    }

    .scorecard-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 30px;
    }

    .scorecard-year {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #66788a;
        font-size: 13px;
        font-weight: 600;
    }

    .scorecard-year select {
        width: 140px;
        min-height: 42px;
        border-color: var(--score-border);
        background-color: #fff;
    }

    .scorecard-year select:focus {
        border-color: #77b3c5;
        box-shadow: 0 0 0 .22rem rgba(23, 107, 135, .14);
    }

    .scorecard-heading {
        margin: 0 auto 34px;
        text-align: center;
    }

    .scorecard-heading .eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 12px;
        color: var(--score-accent);
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .scorecard-heading h1 {
        margin: 0;
        color: var(--score-ink);
        font-size: clamp(26px, 3.2vw, 40px);
        font-weight: 700;
        letter-spacing: -.04em;
    }

    .scorecard-heading h2 {
        margin: 8px 0 0;
        color: #66788a;
        font-size: 18px;
        font-weight: 500;
    }

    .podium-row {
        row-gap: 18px;
        margin-bottom: 24px;
    }

    .winner-card {
        position: relative;
        width: 100%;
        min-height: 186px;
        height: 100%;
        padding: 22px;
        overflow: hidden;
        border: 1px solid transparent;
        border-radius: 16px;
        box-shadow: 0 10px 26px rgba(22, 52, 75, .08);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .winner-card::after {
        position: absolute;
        right: -24px;
        bottom: -44px;
        width: 130px;
        height: 130px;
        border: 20px solid rgba(255, 255, 255, .18);
        border-radius: 50%;
        content: "";
        pointer-events: none;
    }

    .winner-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 34px rgba(22, 52, 75, .14);
    }

    .first-place {
        color: #fff;
        border-color: rgba(37, 99, 235, .35);
        background: linear-gradient(135deg, #12355b, #2563eb);
    }

    .second-place {
        color: #fff;
        border-color: rgba(20, 184, 166, .35);
        background: linear-gradient(135deg, #0f766e, #14b8a6);
    }

    .third-place {
        color: #fff;
        border-color: rgba(56, 189, 248, .4);
        background: linear-gradient(135deg, #0e7490, #38bdf8);
    }

    .position-top-right {
        position: absolute;
        top: 18px;
        right: 18px;
        z-index: 1;
        display: grid;
        width: 48px;
        height: 48px;
        place-items: center;
        border-radius: 50%;
        color: #12355b;
        background: rgba(255, 255, 255, .72);
        font-size: 14px;
        font-weight: 800;
    }

    .card-content {
        position: relative;
        z-index: 1;
        text-align: left;
    }

    .card-content h5 {
        margin: 0 0 2px;
        color: inherit;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
        opacity: .7;
    }

    .card-content p {
        margin: 4px 0 0;
        font-size: 14px;
    }

    .card-content p:first-of-type {
        margin-bottom: 14px;
        font-size: 18px;
        font-weight: 700;
    }

    .best-shooter-card {
        margin-bottom: 22px;
        padding: 20px 24px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 16px;
        color: #fff;
        background: linear-gradient(115deg, #12355b, #176b87);
        box-shadow: 0 12px 28px rgba(18, 53, 91, .18);
    }

    .best-shooter-card .row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px 28px;
        margin: 0;
    }

    .best-shooter-card .row > div {
        width: auto;
        padding: 0;
    }

    .best-shooter-card h5 {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
    }

    .best-shooter-card strong {
        color: rgba(255, 255, 255, .72);
        font-size: 12px;
        letter-spacing: .04em;
        text-transform: uppercase;
    }

    .best-shooter-card .row > div:not(:first-child) {
        font-size: 14px;
        font-weight: 600;
    }

    .participants-table-card {
        overflow: hidden;
        border: 1px solid var(--score-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 8px 24px rgba(31, 63, 87, .07);
    }

    #participantsTable {
        margin: 0;
        font-size: 14px;
    }

    #participantsTable thead th {
        padding: 14px 12px;
        color: #35566d;
        background: var(--score-soft);
        white-space: nowrap;
    }

    #participantsTable tbody td {
        padding: 13px 12px;
    }

    #participantsTable tbody tr:last-child td {
        border-bottom: 0;
    }

    #participantsTable tbody tr:hover {
        background: #f3f8fb;
    }

    #participantsTable .empty-state {
        padding: 48px 16px;
        color: #66788a;
        text-align: center;
    }

    #participantsTable .empty-state i {
        display: block;
        margin-bottom: 8px;
        color: #8ca3b4;
        font-size: 28px;
    }

    @media (max-width: 767.98px) {
        .scorecard-page {
            padding: 20px 14px 40px;
        }

        .scorecard-toolbar {
            margin-bottom: 24px;
        }

        .scorecard-heading {
            margin-bottom: 26px;
        }

        .winner-card {
            min-height: 166px;
        }

        .best-shooter-card {
            padding: 18px;
        }
    }
</style>
@endpush

@section('content')
<div class="container scorecard-page">

    <div class="scorecard-toolbar">
        <a href="{{ route('student.index') }}" class="btn scorecard-back">
            <i class='bx bx-arrow-back' aria-hidden="true"></i> Back
        </a>
        <label class="scorecard-year" for="yearFilter">
            <span>Competition year</span>
            <select id="yearFilter" class="form-select">
                <option value="">Year</option>
                @for ($y = 2025; $y <= date('Y') + 5; $y++)
                    <option value="{{ $y }}" {{ $y == $defaultYear ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
            </select>
        </label>
    </div>

    <div class="scorecard-heading">
        <div class="eyebrow"><i class="bx bx-trophy" aria-hidden="true"></i> Competition results</div>
        <h1>National Water Rocket Competition</h1>
        <h2>Score Card</h2>
    </div>

    <div class="row podium-row">
        <div class="col-md-4 mb-3">
            <div class="winner-card first-place" id="firstPlaceCard">
                <div class="position-top-right">1st</div>
                <div class="card-content">
                    <h5 class="fw-bold">Name:</h5>
                    <p>{{ $firstPlace->Name ?? '---' }}</p>
                    <p><strong>Avg:</strong> {{ isset($firstPlace->average) ? number_format($firstPlace->average,3) : '---' }}</p>
                    <p><strong>Prize Amount:</strong> {{ $firstPlace->prize ?? '---' }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="winner-card second-place" id="secondPlaceCard">
                <div class="position-top-right">2nd</div>
                <div class="card-content">
                    <h5 class="fw-bold">Name:</h5>
                    <p>{{ $secondPlace->Name ?? '---' }}</p>
                    <p><strong>Avg:</strong> {{ isset($secondPlace->average) ? number_format($secondPlace->average,3) : '---' }}</p>
                    <p><strong>Prize Amount:</strong> {{ $secondPlace->prize ?? '---' }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="winner-card third-place" id="thirdPlaceCard">
                <div class="position-top-right">3rd</div>
                <div class="card-content">
                    <h5 class="fw-bold">Name:</h5>
                    <p>{{ $thirdPlace->Name ?? '---' }}</p>
                    <p><strong>Avg:</strong> {{ isset($thirdPlace->average) ? number_format($thirdPlace->average,3) : '---' }}</p>
                    <p><strong>Prize Amount:</strong> {{ $thirdPlace->prize ?? '---' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="best-shooter-card" id="bestShooterCard">
        <div class="row">
            <div><h5><i class="bx bx-medal me-2" aria-hidden="true"></i>Best Shooter</h5></div>
            <div><strong>Name</strong><br>{{ $bestShooter->Name ?? '---' }}</div>
            <div><strong>Attempt 1</strong><br>{{ isset($bestShooter->Attempt_1) ? number_format($bestShooter->Attempt_1, 3) : '---' }}</div>
            <div><strong>Attempt 2</strong><br>{{ isset($bestShooter->Attempt_2) ? number_format($bestShooter->Attempt_2, 3) : '---' }}</div>
            <div><strong>Average</strong><br>{{ isset($bestShooter->average) ? number_format($bestShooter->average, 3) : '---' }}</div>
        </div>
    </div>


    <div class="table-responsive participants-table-card">
        <table class="table table-bordered text-center" id="participantsTable">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Attempt 1 (m)</th>
                    <th>Attempt 2 (m)</th>
                    <th>Average (m)</th>
                    <th>Place</th>
                    <th>Prize</th>
                    <th>Year</th>
                    <th>Certificate Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($participants as $p)
                <tr>
                    <td>{{ $p->Name }}</td>
                    <td>{{ $p->Attempt_1 }}</td>
                    <td>{{ $p->Attempt_2 }}</td>
                    <td>{{ isset($p->average) ? number_format($p->average,3) : '---' }}</td>
                    <td>{{ $p->place ?? '---' }}</td>
                    <td>{{ $p->prize ?? '---' }}</td>
                    <td>{{ $p->Year }}</td>
                    <td>{{ $p->certificate_status ?? '---' }}</td>
                </tr>
                @empty
                <tr>
                    <td class="empty-state" colspan="8">
                        <i class="bx bx-trophy" aria-hidden="true"></i>
                        No participants found for this year.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection

@push('js')
<script>
    $(document).ready(function() {

        function formatNumber(value) {
            return (value !== null && value !== undefined) ? Number(value).toFixed(3) : '---';
        }

        function updateWinnerCards(data) {
            $('#firstPlaceCard').html(`
                <div class="position-top-right">1st</div>
                <div class="card-content">
                    <h5>Name</h5>
                    <p>${data.firstPlace?.Name ?? '---'}</p>
                    <p><strong>Average:</strong> ${formatNumber(data.firstPlace?.average)}</p>
                    <p><strong>Prize:</strong> ${data.firstPlace?.prize ?? '---'}</p>
                </div>
            `);
            $('#secondPlaceCard').html(`
                <div class="position-top-right">2nd</div>
                <div class="card-content">
                    <h5>Name</h5>
                    <p>${data.secondPlace?.Name ?? '---'}</p>
                    <p><strong>Average:</strong> ${formatNumber(data.secondPlace?.average)}</p>
                    <p><strong>Prize:</strong> ${data.secondPlace?.prize ?? '---'}</p>
                </div>
            `);
            $('#thirdPlaceCard').html(`
                <div class="position-top-right">3rd</div>
                <div class="card-content">
                    <h5>Name</h5>
                    <p>${data.thirdPlace?.Name ?? '---'}</p>
                    <p><strong>Average:</strong> ${formatNumber(data.thirdPlace?.average)}</p>
                    <p><strong>Prize:</strong> ${data.thirdPlace?.prize ?? '---'}</p>
                </div>
            `);
        }

        function updateBestShooterCard(data) {
            $('#bestShooterCard').html(`
                <div class="row">
                    <div><h5><i class="bx bx-medal me-2" aria-hidden="true"></i>Best Shooter</h5></div>
                    <div><strong>Name</strong><br>${data.bestShooter?.Name || '---'}</div>
                    <div><strong>Attempt 1</strong><br>${formatNumber(data.bestShooter?.Attempt_1)}</div>
                    <div><strong>Attempt 2</strong><br>${formatNumber(data.bestShooter?.Attempt_2)}</div>
                    <div><strong>Average</strong><br>${formatNumber(data.bestShooter?.average)}</div>
                </div>
            `);
        }


        function updateParticipantsTable(participants) {
            let tbody = '';
            if (participants.length === 0) {
                tbody = `<tr><td colspan="8">No participants found for this year.</td></tr>`;
            } else {
                participants.forEach(p => {
                    tbody += `<tr>
                    <td>${p.Name}</td>
                    <td>${p.Attempt_1}</td>
                    <td>${p.Attempt_2}</td>
                    <td>${formatNumber(p.average)}</td>
                    <td>${p.place ?? '---'}</td>
                    <td>${p.prize ?? '---'}</td>
                    <td>${p.Year}</td>
                    <td>${p.certificate_status ?? '---'}</td>
                </tr>`;
                });
            }
            $('#participantsTable tbody').html(tbody);
        }

        $('#yearFilter').change(function() {
            let year = $(this).val();
            $.ajax({
                url: "{{ route('scorecard1.filter') }}",
                type: 'GET',
                data: {
                    year: year
                },
                success: function(data) {
                    updateWinnerCards(data);
                    updateBestShooterCard(data);
                    updateParticipantsTable(data.participants);
                },
                error: function(xhr, status, error) {
                    console.error(error);
                    alert('Failed to fetch data for the selected year.');
                }
            });
        });

    });
</script>
@endpush