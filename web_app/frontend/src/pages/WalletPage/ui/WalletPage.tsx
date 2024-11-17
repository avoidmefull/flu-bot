import { FC, useCallback, useEffect, useState } from "react";
import { classNames } from "shared/lib/classNames/classNames";
import cls from "./WalletPage.module.scss";
import { Button } from "shared/ui/Button/Button";
import Lottie from "lottie-react";
import flyingMoney from "shared/assets/lottieJsons/flyingMoney.json";
import { Navbar } from "widgets/Navbar";
import { BirdsBackground } from "widgets/BirdsBackground";
import DoneIcon from "shared/assets/icons/doneIcon.svg";
import { DownModalWindow } from "widgets/DownModalWindow";
import { Page as DownmadalWindowType } from "widgets/DownModalWindow/ui/DownModalWindow";
import toncoinLogo from "shared/assets/imgs/toncoinLogo.png";
import usdtLogo from "shared/assets/imgs/usdtLogo.png";
import notLogo from "shared/assets/imgs/notLogo.png";
import { useTonConnectUI } from "@tonconnect/ui-react";
import { Address } from "@ton/core";
import { PageLoader } from "pages/PageLoader";

interface WalletPageProps {
  className?: string;
}

const WalletPage: FC<WalletPageProps> = ({ className }) => {
  const [isModalOpen, setIsModalOpen] = useState<boolean | null>(false);

  const handleOpenModal = () => {
    setIsModalOpen(true);
  };

  const handleCloseModal = () => {
    setIsModalOpen(false);
  };

  const [tonConnectUI] = useTonConnectUI();
  const [tonWalletAdress, setTonWalletAdress] = useState<string | null>(null);
  const [isLoading, setIsLoading] = useState(true);

  const handleWalletConnection = useCallback((adress: string) => {
    setTonWalletAdress(adress);
    setIsLoading(false);
  }, []);

  const handleWalletDisconnection = useCallback(() => {
    setTonWalletAdress(null);
    setIsLoading(false);
  }, []);

  useEffect(() => {
    const checkWalletConnection = async () => {
      if (tonConnectUI.account?.address) {
        handleWalletConnection(tonConnectUI.account?.address);
      } else {
        handleWalletDisconnection();
      }
    };

    checkWalletConnection();

    const unsubscribe = tonConnectUI.onStatusChange((wallet) => {
      if (wallet) {
        handleWalletConnection(wallet.account.address);
      } else {
        handleWalletDisconnection();
      }
    });

    return () => {
      unsubscribe();
    };
  }, [tonConnectUI, handleWalletConnection, handleWalletDisconnection]);

  const handleWalletAction = async () => {
    if (tonConnectUI.connected) {
      setIsLoading(true);
      await tonConnectUI.disconnect();
    } else {
      await tonConnectUI.openModal();
    }
  };

  const formatAdress = (address: string) => {
    const tempAdress = Address.parse(address).toString();
    return `${tempAdress.slice(0, 4)}...${tempAdress.slice(-4)}`;
  };

  if (isLoading) {
    return <PageLoader className={cls.PageLoader} />;
  }
  return (
    <div className={classNames(cls.WalletPage, {}, [className])}>
      <div
        className={classNames(cls.Overlay, { [cls.isOpen]: isModalOpen })}
        onClick={handleCloseModal}
      ></div>
      <div className={cls.ContentWrapper}>
        <div
          className={classNames(
            cls.Content,
            { [cls.Connected]: tonWalletAdress },
            [className]
          )}
        >
          {tonWalletAdress ? (
            <>
              <Lottie
                animationData={flyingMoney}
                className={cls.AnimatedEmoji}
              />
              <div className={cls.AdressContainer}>
                <h1 className={cls.Adress} onClick={handleOpenModal}>
                  {formatAdress(tonWalletAdress)} &rsaquo;
                </h1>
                <div className={cls.StatusContainer}>
                  <DoneIcon className={cls.StatusIcon} />
                  <p className={cls.Status}>Active</p>
                </div>
              </div>
              <h2 className={cls.ConnectedWalletSubtitle}>
                The tokens our application will work with in the future.
              </h2>
              <div className={cls.CurrencyContainer}>
                <div className={cls.TonContainer}>
                  <div>
                    <img
                      src={toncoinLogo}
                      alt="toncoinLogo"
                      loading="lazy"
                      className={cls.CurrencyLogo}
                    />
                  </div>
                  <span className={cls.NameAndAmountContainer}>
                    <h2 className={cls.CryptoName}>TONCOIN</h2>
                    <p className={cls.CryptoAmount}>$TON</p>
                  </span>
                </div>
                <div className={cls.AmountInUsd}>
                  <h2 className={cls.Amount}></h2>
                </div>
              </div>
              <div className={cls.CurrencyContainer}>
                <div className={cls.TonContainer}>
                  <div>
                    <img
                      src={usdtLogo}
                      alt="usdtLogo"
                      loading="lazy"
                      className={cls.CurrencyLogo}
                    />
                  </div>
                  <span className={cls.NameAndAmountContainer}>
                    <h2 className={cls.CryptoName}>USDT</h2>
                    <p className={cls.CryptoAmount}>$USDT</p>
                  </span>
                </div>
                <div className={cls.AmountInUsd}>
                  <h2 className={cls.Amount}></h2>
                </div>
              </div>
              <div className={cls.CurrencyContainer}>
                <div className={cls.TonContainer}>
                  <div>
                    <img
                      src={notLogo}
                      alt="notLogo"
                      loading="lazy"
                      className={cls.CurrencyLogo}
                    />
                  </div>
                  <span className={cls.NameAndAmountContainer}>
                    <h2 className={cls.CryptoName}>NOTCOIN</h2>
                    <p className={cls.CryptoAmount}>$NOT</p>
                  </span>
                </div>
                <div className={cls.AmountInUsd}>
                  <h2 className={cls.Amount}></h2>
                </div>
              </div>
            </>
          ) : (
            <>
              <Lottie
                animationData={flyingMoney}
                className={cls.AnimatedEmoji}
              />
              <h1 className={cls.Title}>Levelling up</h1>
              <p className={cls.Description}>
                Connect your wallet to access upcoming crypto features. Our team
                is working hard to bring them to you soon!
              </p>
            </>
          )}
        </div>
        <div className={cls.ButtonContainer}>
          {!tonWalletAdress && (
            <Button
              className={cls.ConnectWalletButton}
              onClick={handleWalletAction}
            >
              Connect wallet
            </Button>
          )}
        </div>
      </div>
      <Navbar className={cls.NavbarPlaceholder}></Navbar>
      {tonWalletAdress && (
        <DownModalWindow
          className={cls.DownModalWindow}
          page={DownmadalWindowType.Wallet}
          isOpen={isModalOpen}
          onClose={handleCloseModal}
          cryptoAdress={tonWalletAdress}
          walletDisconnect={handleWalletDisconnection}
        ></DownModalWindow>
      )}
      <BirdsBackground className={cls.BirdsBackground} />
    </div>
  );
};

export default WalletPage;
