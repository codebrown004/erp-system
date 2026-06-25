import { createIcons, icons } from 'lucide';

const refreshIcons = () => createIcons({ icons });

document.addEventListener('DOMContentLoaded', refreshIcons);
document.addEventListener('livewire:navigated', refreshIcons);
document.addEventListener('livewire:updated', refreshIcons);
