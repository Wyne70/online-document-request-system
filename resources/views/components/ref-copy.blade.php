<span style="display:inline-flex;align-items:center;gap:6px;white-space:nowrap">
    <strong style="letter-spacing:.5px">{{ $ref }}</strong>
    <button type="button" class="ref-copy-btn" data-copy="{{ $ref }}"
            title="Copy reference number"
            aria-label="Copy reference number {{ $ref }}"
            style="border:1px solid var(--border,#ddd);background:transparent;border-radius:6px;
                   cursor:pointer;font-size:11px;padding:2px 7px;line-height:1.4;color:inherit">Copy</button>
</span>
