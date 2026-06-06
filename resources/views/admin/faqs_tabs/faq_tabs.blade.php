<a href="{{ route('admin.faqs.index') }}" @if (basename(request()->url()) == 'faqs') class="active" @endif>Home'Guide</a>
<a href="{{ route('admin.faqs.owner') }}" @if (basename(request()->url()) == 'faqs-owner') class="active" @endif>Owner'Guide</a>
<a href="{{ route('admin.faqs.driver') }}" @if (basename(request()->url()) == 'faqs-driver') class="active" @endif>Driver'Guide</a>
<a href="{{ route('admin.faqs.contact') }}" @if (basename(request()->url()) == 'faqs-contact') class="active" @endif>Contact us'Guide</a>

<style>
    .dropdownNav:nth-child(9) .accordion .link.active .active{
        color: #336aea !important;
    }
    
        .dropdownNav:nth-child(9) .accordion .link.active .active .img{
        display: none !important
    }
    .dropdownNav:nth-child(9) .accordion .link.active .active .hover-img{
        display: flex !important;
    }
</style>

<script>
    window.addEventListener("DOMContentLoaded", function() {
        setTimeout(()=>{
            document.querySelector('#aside .admin_primary_nav .dropdownNav:nth-child(9) .accordion').classList.add("active")
            document.querySelector('#aside .admin_primary_nav .dropdownNav:nth-child(9) .accordion .link:nth-child(1)').classList.add("active")
        }, 200)
    }, false);
</script>