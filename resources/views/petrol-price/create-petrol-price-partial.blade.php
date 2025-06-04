@php
    $today = \Carbon\Carbon::today()->format('Y-m-d');
@endphp
@foreach ($dates as $dateKey => $dateLabel)
    @php
        $price = $petrol_prices->firstWhere('date', $dateKey)->price ?? null;
        $hideInput = false;
        if ($price !== null) {
            if ($dateKey <= $today) {
                $hideInput = true;
            }
        }
    @endphp
    @if (!$hideInput)
        <div class="col-12 col-md-6 col-lg-3">
            <div class="floating-form mb-3">
                <input class="form-control @error("price.$dateKey") is-invalid @enderror" 
                       name="price[{{ $dateKey }}]" 
                       placeholder="none"
                       type="number" 
                       value="{{ old("price.$dateKey", $petrol_prices->firstWhere('date', $dateKey)->price ?? '') }}">
                <label class="form-label">{{ $dateLabel }}</label>
                @error("price.$dateKey")
                    <div class="invalid-feedback d-block">
                        <span style="font-size: small; color: #F00AC8;">{{ $errors->first("price.$dateKey") }}</span>
                    </div>
                @enderror
            </div>
        </div>
    @endif
@endforeach