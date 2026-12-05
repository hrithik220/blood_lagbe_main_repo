/**
 * The dependent division -> district -> upazila dropdowns.
 *
 * The lists are fetched from the small JSON endpoint on /api/locations, so
 * the three dropdowns stay in sync without shipping every location to the
 * browser up front.
 */
export function locationPicker(initialDistrictId = null, initialDivisionId = null) {
    return {
        divisionId: initialDivisionId ? String(initialDivisionId) : '',
        districtId: initialDistrictId ? String(initialDistrictId) : '',
        upazilaId: '',
        districts: [],
        upazilas: [],
        loading: false,

        init() {
            if (this.divisionId) {
                this.loadDistricts();
            }
        },

        async loadDistricts() {
            if (!this.divisionId) {
                this.districts = [];
                this.districtId = '';
                this.upazilas = [];
                this.upazilaId = '';
                return;
            }

            this.loading = true;

            try {
                const response = await fetch(`/api/locations/districts?division_id=${this.divisionId}`);
                const data = await response.json();

                this.districts = data.districts ?? [];
                this.districtId = this.districts.some((d) => String(d.id) === String(this.districtId))
                    ? this.districtId
                    : '';
                this.upazilas = [];
                this.upazilaId = '';
            } catch (error) {
                this.districts = [];
            } finally {
                this.loading = false;
            }
        },

        async loadUpazilas() {
            if (!this.districtId) {
                this.upazilas = [];
                this.upazilaId = '';
                return;
            }

            this.loading = true;

            try {
                const response = await fetch(`/api/locations/upazilas?district_id=${this.districtId}`);
                const data = await response.json();

                this.upazilas = data.upazilas ?? [];
                this.upazilaId = this.upazilas.some((u) => String(u.id) === String(this.upazilaId))
                    ? this.upazilaId
                    : '';
            } catch (error) {
                this.upazilas = [];
            } finally {
                this.loading = false;
            }
        },
    };
}
