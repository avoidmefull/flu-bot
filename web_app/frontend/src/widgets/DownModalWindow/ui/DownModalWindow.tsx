import { classNames } from "shared/lib/classNames/classNames";
import cls from "./DownModalWindow.module.scss";
import CrossIcon from "shared/assets/icons/crossIcon.svg";
import { useNotification } from "app/providers/NotificationProvider/index";
import { Address } from "@ton/core";

export enum Page {
  Friends = "Friends",
  Wallet = "Wallet",
}

interface DownModalWindowProps {
  className?: string;
  page: Page;
  isOpen: boolean;
  onClose: () => void;
  referalLink?: string;
  cryptoAdress?: string;
  walletDisconnect?: () => void;
}

export const DownModalWindow = (props: DownModalWindowProps) => {
  const {
    className,
    page,
    isOpen,
    onClose,
    referalLink,
    cryptoAdress,
    walletDisconnect,
  } = props;
  const { addNotification } = useNotification();

  const sendReferalLink = async (text: string) => {
    const tg = window.Telegram.WebApp;
    const telegramUrl = `https://t.me/share/url?url=${encodeURIComponent(
      referalLink
    )}&text=${encodeURIComponent(text)}`;
    tg.openTelegramLink(telegramUrl);
  };

  const copyReferalLink = async () => {
    await navigator.clipboard.writeText(referalLink);
    addNotification("Referral link copied successfully!", "success");
  };

  const formatAdress = (address: string) => {
    const tempAdress = Address.parse(address).toString();
    return `${tempAdress.slice(0, 4)}...${tempAdress.slice(-4)}`;
  };

  const copyCryptoAdress = async () => {
    await navigator.clipboard.writeText(cryptoAdress);
    addNotification("Ton adress copied successfully!", "success");
  };

  const getButtonsForPage = (page: Page) => {
    const buttons = {
      [Page.Friends]: (
        <>
          <button
            className={cls.ActionButton}
            onClick={() => {
              sendReferalLink(
                "Join me on Flu and let's earn together! Use my invite link to join the fun. 🌟"
              );
            }}
          >
            Send
          </button>
          <button className={cls.ActionButton} onClick={copyReferalLink}>
            Copy Link
          </button>
        </>
      ),
      [Page.Wallet]: (
        <>
          <button className={cls.ActionButton} onClick={copyCryptoAdress}>
            {formatAdress(cryptoAdress)}
          </button>
          <button
            className={cls.DisconnectButton}
            onClick={() => {
              walletDisconnect();
              onClose();
            }}
          >
            Disconnect
          </button>
        </>
      ),
    };

    return buttons[page] || null;
  };

  const getHeaderText = (page: Page) => {
    switch (page) {
      case Page.Friends:
        return "Invite a friend";
      case Page.Wallet:
        return "Wallet";
    }
  };

  const getCloseButtonStyle = (page: Page) => {
    const buttons = {
      [Page.Friends]: (
        <>
          <button className={cls.CloseFriendsModal} onClick={onClose}>
            Close
          </button>
        </>
      ),
      [Page.Wallet]: (
        <>
          <button className={cls.CloseWalletModal} onClick={onClose}>
            Close
          </button>
        </>
      ),
    };

    return buttons[page] || null;
  };

  return (
    <div
      className={classNames(cls.Overlay, { [cls.isOpen]: isOpen }, [className])}
    >
      <div className={cls.ModalContent}>
        <div className={cls.Header}>
          <h2 className={cls.HeaderText}>{getHeaderText(page)}</h2>
          <button className={cls.CloseButton} onClick={onClose}>
            <CrossIcon className={cls.crossIcon} />
          </button>
        </div>
        <div className={cls.Body}>{getButtonsForPage(page)}</div>
        <div className={cls.Footer}>{getCloseButtonStyle(page)}</div>
      </div>
    </div>
  );
};
