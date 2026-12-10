// Miestai, kuriuose siunta pristatoma gavėjo adresu.
// Priemiesčiai ir kiti miestai kol kas neaptarnaujami.
const ADDRESS_DELIVERY_CITIES = ['vilnius', 'kaunas', 'klaipeda'];

const normalize = (value: string): string =>
  value
    .normalize('NFD')
    .replace(/[̀-ͯ]/g, '')
    .trim()
    .toLowerCase();

export const isAddressDeliveryCity = (city: string | null | undefined): boolean =>
  !!city && ADDRESS_DELIVERY_CITIES.includes(normalize(city));

// Atstumas tiesia linija tarp dviejų koordinačių, kilometrais.
export const distanceKm = (
  from: { lat: number; lng: number },
  to: { lat: number; lng: number },
): number => {
  const toRad = (deg: number) => (deg * Math.PI) / 180;
  const dLat = toRad(to.lat - from.lat);
  const dLng = toRad(to.lng - from.lng);
  const a =
    Math.sin(dLat / 2) ** 2 +
    Math.cos(toRad(from.lat)) * Math.cos(toRad(to.lat)) * Math.sin(dLng / 2) ** 2;
  return 6371 * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
};

export const formatDistance = (km: number, locale = 'lt'): string => {
  if (km < 1) {
    return `${Math.max(50, Math.round(km * 20) * 50)} m`;
  }
  const digits = km < 10 ? 1 : 0;
  return `${km.toLocaleString(locale, { minimumFractionDigits: digits, maximumFractionDigits: digits })} km`;
};
