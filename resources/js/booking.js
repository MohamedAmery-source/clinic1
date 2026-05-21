document.addEventListener('DOMContentLoaded', function () {
    const specialtySelect = document.getElementById('specialty');
    const doctorSelect = document.getElementById('doctor');

    if (!specialtySelect || !doctorSelect) return;

    specialtySelect.addEventListener('change', function () {
        const specId = this.value;
        Array.from(doctorSelect.options).forEach(opt => {
            const optSpec = opt.getAttribute('data-specialty');
            opt.hidden = specId ? (optSpec !== specId) : false;
        });

        if (doctorSelect.selectedOptions[0] && doctorSelect.selectedOptions[0].getAttribute('data-specialty') !== specId) {
            doctorSelect.value = '';
        }
    });
});