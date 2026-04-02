(function () {
  const settings = window.wc?.wcSettings?.getSetting('opentaler_data', {});
  const label = settings.title || 'GNU Taler';

  const Content = () => {
    return window.wp.element.createElement(
      'div',
      {},
      settings.description || 'Pay privately with GNU Taler.'
    );
  };

  const BlockGateway = {
    name: 'opentaler',
    label,
    content: window.wp.element.createElement(Content, null),
    edit: window.wp.element.createElement(Content, null),
    canMakePayment: () => true,
    ariaLabel: label,
    supports: {
      features: settings.supports || ['products']
    }
  };

  if (window.wc?.wcBlocksRegistry?.registerPaymentMethod) {
    window.wc.wcBlocksRegistry.registerPaymentMethod(BlockGateway);
  }
})();
