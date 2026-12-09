const maxPhoneNumberLength = 20;
const maxZipCodeLength = 5;
const maxRecipientCodeLength = 4;

export const getMaxInputNumberLength = (name: string): number => {
  switch (name) {
    case 'phone':
      return maxPhoneNumberLength;
    case 'zip_code':
      return maxZipCodeLength;
    case 'recipient_code':
      return maxRecipientCodeLength;
    default:
      return 0;
  }
};
