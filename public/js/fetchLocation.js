document.addEventListener("DOMContentLoaded", () => {
    const provinceSelect = document.getElementById("province-select");
    const citySelect = document.getElementById("city-select");
    const districtSelect = document.getElementById("district-select");
    if (!provinceSelect || !citySelect || !districtSelect) return;

    const hiddenProvince = document.getElementById("hidden-province");
    const hiddenCity = document.getElementById("hidden-city");
    const hiddenDistrict = document.getElementById("hidden-district");
    const addressField = document.getElementById("address");

    let provinceName = "";
    let cityName = "";
    let districtName = "";

    const updateAddress = () => {
        if (addressField) {
            addressField.value = [districtName, cityName, provinceName].filter(Boolean).join(", ");
        }
    };

    fetch("/api/locations/provinces")
        .then((res) => res.json())
        .then((data) => {
            if (!Array.isArray(data)) return;
            data.forEach((province) => {
                const option = document.createElement("option");
                option.value = province.id;
                option.textContent = province.name;
                provinceSelect.appendChild(option);
            });
        })
        .catch(() => {});

    provinceSelect.addEventListener("change", function () {
        const selectedProvince = this.value;
        provinceName = selectedProvince ? this.options[this.selectedIndex].text : "";
        cityName = "";
        districtName = "";

        if (hiddenProvince) hiddenProvince.value = provinceName;
        if (hiddenCity) hiddenCity.value = "";
        if (hiddenDistrict) hiddenDistrict.value = "";

        citySelect.innerHTML = '<option value="">Select Regency</option>';
        districtSelect.innerHTML = '<option value="">Select District</option>';

        if (selectedProvince) {
            fetch(`/api/locations/cities?province_id=${encodeURIComponent(selectedProvince)}`)
                .then((res) => res.json())
                .then((cities) => {
                    if (!Array.isArray(cities)) return;
                    cities.forEach((city) => {
                        const option = document.createElement("option");
                        option.value = city.id;
                        option.textContent = city.name;
                        citySelect.appendChild(option);
                    });
                })
                .catch(() => {});
        }
        updateAddress();
    });

    citySelect.addEventListener("change", function () {
        const selectedCity = this.value;
        cityName = selectedCity ? this.options[this.selectedIndex].text : "";
        districtName = "";

        if (hiddenCity) hiddenCity.value = cityName;
        if (hiddenDistrict) hiddenDistrict.value = "";

        districtSelect.innerHTML = '<option value="">Select District</option>';

        if (selectedCity) {
            fetch(`/api/locations/districts?city_id=${encodeURIComponent(selectedCity)}`)
                .then((res) => res.json())
                .then((districts) => {
                    if (!Array.isArray(districts)) return;
                    districts.forEach((district) => {
                        const option = document.createElement("option");
                        option.value = district.id;
                        option.textContent = district.name;
                        districtSelect.appendChild(option);
                    });
                })
                .catch(() => {});
        }
        updateAddress();
    });

    districtSelect.addEventListener("change", function () {
        const selectedDistrict = this.value;
        districtName = selectedDistrict ? this.options[this.selectedIndex].text : "";
        if (hiddenDistrict) hiddenDistrict.value = districtName;
        updateAddress();
    });
});
