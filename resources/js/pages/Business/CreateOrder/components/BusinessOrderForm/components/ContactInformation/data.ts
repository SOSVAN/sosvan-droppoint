const data = {
  form: {
    inputs: [
      {
        key: 'senderPhone',
        name: 'sender_phone',
        title: 'sender_phone',
        subtitle: 'enter_sender_phone',
        placeholder: 'enter_phone_number',
        dataType: 'text',
        type: 'phone',
        icon: '/icons/small-icons/phone-small.svg',
        validation: '',
        value: ''
      },
      {
        key: 'recipientPhone',
        name: 'recipient_phone',
        title: 'recipient_phone',
        subtitle: 'enter_recipient_phone',
        placeholder: 'enter_phone_number',
        dataType: 'text',
        type: 'phone',
        icon: '/icons/small-icons/phone-small.svg',
        validation: '',
        value: ''
      },
      {
        key: 'recipientName',
        name: 'recipient_name',
        title: 'recipient_name',
        subtitle: 'enter_recipient_name',
        placeholder: 'enter_recipient_name',
        dataType: 'text',
        type: 'text',
        icon: '/icons/small-icons/user-small.svg',
        validation: '',
        value: ''
      },
      {
        key: 'recipientEmail',
        name: 'recipient_email',
        title: 'recipient_email',
        subtitle: 'enter_recipient_email',
        placeholder: 'enter_email',
        dataType: 'email',
        type: 'email',
        icon: '/icons/small-icons/email-small.svg',
        validation: '',
        value: ''
      }
    ]
  }
}

export default data
