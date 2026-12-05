import './bootstrap';

import Alpine from 'alpinejs';
import { locationPicker } from './location-picker';

window.Alpine = Alpine;

// Register the dependent location dropdowns used by the request form.
Alpine.data('locationPicker', locationPicker);

Alpine.start();
