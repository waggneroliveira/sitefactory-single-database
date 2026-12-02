<div class="h5 text-color-footer mb-1 font-changa font-16 font-bold map-footer">Newsletter</div>
<div class="news_letter">
    <p class="text-color-footer font-15">Inscreva-se e seja o primeiro a receber promoções incríveis</p>
    
    <form id="newsletter-form" action="{{ route('send-newsletter') }}" method="POST">
        @csrf

        <div class="form-group">
            <input type="email" id="email" name="email" class="form-control" placeholder="Informe seu email" required>

            <button type="submit" class="btn" aria-label="subscribe">
                <i class="bi bi-send-fill"></i>
            </button>
        </div>

        <label class="text-color-footer font-12 d-flex justify-content-start gap-1 align-items-center mt-2">
            <input name="term_privacy" type="checkbox" id="privacy-policy" required>
            Concordo com a Política de Privacidade da Whiweb.
        </label>
    </form>
</div>

<style>
    .channel-info {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .channel-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: rgba(87, 63, 208, 0.15);
        border: 1px solid rgba(87, 63, 208, 0.3);
        color: #a393ff;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .channel-details .h4 {
        font-size: 14px;
        color: #94a3b8;
        margin: 0 0 4px 0;
        font-weight: 500;
    }

    .channel-details p {
        font-size: 16px;
        font-weight: 700;
        color: #ffffff;
        margin: 0;
    }

    .btn-channel-action {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.15);
        color: #ffffff;
        padding: 10px 18px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-channel-action:hover {
        background: #ffffff;
        color: #000000;
        border-color: #ffffff;
    }

    .btn-channel-primary {
        background: var(--bg-button-one);
        border-color: var(--bg-button-one);
        color: #ffffff;
        box-shadow: 0 6px 20px rgba(87, 63, 208, 0.35);
    }

    .btn-channel-primary:hover {
        background: #452fb3;
        border-color: #452fb3;
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(87, 63, 208, 0.5);
    }

    .cta-toast {
        position: fixed;
        bottom: 30px;
        right: 30px;
        background: var(--bg-button-one);
        color: #ffffff;
        padding: 12px 24px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 14px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        display: flex;
        align-items: center;
        gap: 10px;
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
        z-index: 9999;
        pointer-events: none;
    }

    .cta-toast.show {
        opacity: 1;
        transform: translateY(0);
    }

    footer {
        position: relative;
    }

    footer .top_footer {
        background: var(--black);
        padding: 200px 0 00px 0;
        position: relative;
        overflow: hidden;
    }

    footer .top_footer .logo {
        margin-bottom: 40px;
    }

    footer .top_footer .logo img {
        width: 210PX;
        border-radius: 8px;
    }

    footer .top_footer .abt_side li {
        padding: 0 0 20px 0;
    }

    footer .top_footer .abt_side p {
        padding: 0 80px 20px 0;
    }

    footer .news_letter form .form-group {
        max-width: 430px;
        position: relative;
    }

    footer .news_letter form .form-group .form-control {
        width: 100%;
        background: transparent;
        border: 1px solid var(--bg-button-one);
        border-radius: 10px;
        min-height: 60px;
        color: #000;
        font-weight: 500;
    }

    footer .news_letter form .form-group .form-control::placeholder {
        color: var(--bg-button-one);
    }

    footer .news_letter form .form-group button {
        position: absolute;
        right: 5px;
        top: 5px;
        background: var(--bg-button-one);
        color: var(--white);
        width: 50px;
        height: 50px;
        border-radius: 10px;
        font-size: 20px;
        transition: .4s all;
    }

    footer .news_letter form .form-group button:hover {
        background: var(--white);
        color: var(--bg-button-one);
    }

    footer .news_letter form .note {
        font-size: 14px;
    }
    footer .news_letter form .form-group button {
        position: absolute;
        right: 5px;
        top: 5px;
        background: var(--bg-button-one);
        color: var(--white);
        width: 50px;
        height: 50px;
        border-radius: 10px;
        font-size: 20px;
        transition: .4s all;
    }
</style>

<script>
    function showToast(t) {
        const e = document.getElementById("cta-toast"),
            o = document.getElementById("toast-message");
        e && o && (o.textContent = t, e.classList.add("show"), setTimeout(() => {
            e.classList.remove("show")
        }, 2500))
    }

    document.getElementById('newsletter-form').addEventListener('submit', async function (event) {
        event.preventDefault();

        const form = this;
        const button = form.querySelector('button[type="submit"]');

        button.disabled = true;

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new FormData(form)
            });

            const data = await response.json();

            if (response.ok && data.success) {
                showToast(data.message);
                form.reset();
            } else {
                showToast(data.message ?? 'Não foi possível realizar o cadastro.');
            }
        } catch (error) {
            showToast('Ocorreu um erro. Tente novamente.');
        } finally {
            button.disabled = false;
        }
    });
</script>