
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('fieldReportForm');

    if (!form) return;

    // -----------------------------------------
    // 1. CLIENT UUID
    // -----------------------------------------

    function generateClientUuid() {
        if (window.crypto && crypto.randomUUID) {
            return crypto.randomUUID();
        }

        return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(
            /[xy]/g,
            function (c) {
                const r = Math.random() * 16 | 0;
                const v = c === 'x' ? r : (r & 0x3 | 0x8);

                return v.toString(16);
            }
        );
    }

    const clientUuidInput = document.getElementById('client_uuid');

    if (!clientUuidInput.value) {
        clientUuidInput.value = generateClientUuid();
    }

    // Keep the UUID during repeated submission attempts.
    // This helps prevent duplicate submissions.


    // -----------------------------------------
    // 2. DEFAULT OBSERVATION DATE
    // -----------------------------------------

    const observedAt = document.getElementById('observed_at');

    if (observedAt && !observedAt.value) {
        const now = new Date();

        now.setMinutes(
            now.getMinutes() - now.getTimezoneOffset()
        );

        observedAt.value = now.toISOString().slice(0, 16);
    }


    // -----------------------------------------
    // 3. BARANGAY SELECTION
    // -----------------------------------------

    const barangayInput = document.getElementById('barangay');
    const barangayStatus = document.getElementById('barangayStatus');

    let detectedBarangay = null;

    if (barangayInput) {
        barangayInput.addEventListener('change', function () {

            if (this.value) {
                barangayStatus.textContent = 'Barangay selected.';
                barangayStatus.style.color = 'green';
            } else {
                barangayStatus.textContent = '';
            }

        });
    }


    // -----------------------------------------
    // 4. GPS CAPTURE
    // -----------------------------------------

    const captureGpsButton = document.getElementById('captureGpsButton');

    if (captureGpsButton) {
        captureGpsButton.addEventListener('click', captureLocation);
    }

    function captureLocation() {

        const status = document.getElementById('locationStatus');

        if (!navigator.geolocation) {
            status.textContent =
                'GPS is not supported by this browser.';

            return;
        }

        status.textContent = 'Getting your GPS location...';

        captureGpsButton.disabled = true;

        navigator.geolocation.getCurrentPosition(

            async function (position) {

                const latitude = position.coords.latitude;
                const longitude = position.coords.longitude;
                const accuracy = position.coords.accuracy;

                document.getElementById('latitude').value = latitude;
                document.getElementById('longitude').value = longitude;
                document.getElementById('gps_accuracy_m').value = accuracy;

                status.textContent =
                    'GPS captured. Accuracy: approximately ' +
                    Math.round(accuracy) + ' meters.';

                captureGpsButton.disabled = false;

                await reverseGeocode(latitude, longitude);

            },

            function (error) {

                status.textContent =
                    'Unable to capture GPS: ' + error.message +
                    '. You may still submit the report without GPS.';

                captureGpsButton.disabled = false;

            },

            {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 0
            }

        );
    }


    // -----------------------------------------
    // 5. REVERSE GEOCODING
    // -----------------------------------------

    async function reverseGeocode(latitude, longitude) {

        const status = document.getElementById('locationStatus');

        const detectedBox = document.getElementById('detectedLocation');

        status.textContent = 'Identifying your barangay...';

        detectedBox.hidden = true;

        detectedBarangay = null;

        const url = new URL(
            form.dataset.reverseGeocodeUrl,
            window.location.origin
        );

        url.searchParams.set('lat', latitude);
        url.searchParams.set('lon', longitude);

        try {

            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(
                    result.message || 'Reverse geocoding failed.'
                );
            }

            document.getElementById('detectedAddress').textContent =
                result.display_name || 'Address unavailable';

            detectedBox.hidden = false;

            if (result.location && result.location.barangay) {

                detectedBarangay = result.location.barangay;

                status.textContent =
                    'Matching Apalit barangay found: ' +
                    detectedBarangay;

            } else {

                status.textContent =
                    'No matching Apalit barangay found. ' +
                    'You may select one manually or leave it blank.';

            }

        } catch (error) {

            status.textContent =
                'GPS was captured, but address lookup failed. ' +
                'You can still submit the report.';

        }
    }


    // -----------------------------------------
    // 6. APPLY DETECTED BARANGAY
    // -----------------------------------------

    const useBarangayButton = document.getElementById(
        'useDetectedBarangayButton'
    );

    if (useBarangayButton) {
        useBarangayButton.addEventListener(
            'click',
            useDetectedBarangay
        );
    }

    function useDetectedBarangay() {

        if (!detectedBarangay || !barangayInput) {
            return;
        }

        const matchingOption = Array.from(barangayInput.options)
            .find(option =>
                option.value.toLowerCase() ===
                detectedBarangay.toLowerCase()
            );

        if (matchingOption) {

            barangayInput.value = matchingOption.value;

            barangayStatus.textContent =
                'GPS-suggested barangay selected: ' +
                matchingOption.value;

            barangayStatus.style.color = 'green';

        } else {

            barangayStatus.textContent =
                'Detected barangay is not in the official Apalit list.';

            barangayStatus.style.color = '#dc2626';

        }
    }

});
