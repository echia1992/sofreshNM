// REACT & DEFAULTS
import { Fragment, useState, MouseEvent } from "react";
import { useNavigate } from "react-router-dom";
import { useQuery } from "@tanstack/react-query";
import { Combobox } from "@headlessui/react";

// COMPONENTS, UTILs & LIBs
import Modal from "../../../common/Modal";
import { getStores } from "../../../../lib/handlers/storeHandler";
import { Oval } from "react-loader-spinner";
// import { FcCheckmark } from 'react-icons/fc'

// STYLES
import styles from "./SelectStoreModal.module.scss";

type SelectStoreModalProps = {
  handleCloseSelectStoreModal: () => void;
  isSelectStoreModalOpen: boolean;
};

type StoreDataProps = {
  id: number;
  name: string;
  address: string;
  slug: string;
};

const SelectStoreModal = ({
  handleCloseSelectStoreModal,
  isSelectStoreModalOpen,
}: SelectStoreModalProps) => {
  const navigate = useNavigate();

  // GET STORE DATA
  const { data: storesData, isLoading } = useQuery(["stores"], () =>
    getStores(),
  );

  // COMBO BOX
  const [selectedOption, setSelectedOption] = useState("Select a store");
  const [query, setQuery] = useState("");

  const handleStoreSelection = (event: MouseEvent<HTMLFormElement>) => {
    event.preventDefault();

    localStorage.setItem("soFreshStore", JSON.stringify(selectedOption));
    handleCloseSelectStoreModal();

    const savedStore = localStorage.getItem("soFreshStore");
    const storeName = savedStore && JSON.parse(savedStore)?.slug;
    navigate(`/stores/${storeName}`);
  };

  const filteredStore =
    query === ""
      ? storesData
      : storesData.filter((person: any) => {
          return person.name.toLowerCase().includes(query.toLowerCase());
        });

  return (
    <Modal
      title={`Welcome to Sofresh`}
      subTitle={`Enter your location to select from stores closest to you`}
      onClose={handleCloseSelectStoreModal}
      isOpen={isSelectStoreModalOpen}
      width={`md:max-w-lg`}
    >
      {isLoading ? (
        <div className="w-full flex align-middle justify-center my-32">
          <Oval wrapperClass="ml-2" height={50} width={50} strokeWidth={5} />
        </div>
      ) : (
        <form
          className={styles.soFreshStoreSelectionForm}
          onSubmit={handleStoreSelection}
        >
          <Combobox
            value={selectedOption}
            onChange={setSelectedOption}
            as="div"
            className={`w-full h-12`}
          >
            <Combobox.Input
              onChange={(event) => setQuery(event.target.value)}
              displayValue={(person: any) => person.name}
              className={`w-full h-full ${styles.selectField}`}
              placeholder="Select a store"
            />
            <Combobox.Options
              className={`w-full max-h-[120px] overflow-y-scroll group/optionAddress ${styles.selectOption}`}
            >
              {filteredStore.map((store: StoreDataProps) => (
                <Combobox.Option key={store.id} value={store} as={Fragment}>
                  {({ active, selected }) => (
                    <li
                      className={`flex items-center gap-2 px-4 py-2 cursor-pointer ${
                        active
                          ? "bg-[#FD9F28] text-white"
                          : "bg-white text-black group-hover/optionAddress:text-white"
                      }`}
                    >
                      {/* {selected && <FcCheckmark className='text-lg' />} */}
                      <div className="text-left group-hover/optionAddress:text-white">
                        <p className="line-clamp-1 text-base">{store.name}</p>
                        <p className={`line-clamp-2 text-xs leading-4`}>
                          {store.address}
                        </p>
                      </div>
                    </li>
                  )}
                </Combobox.Option>
              ))}
            </Combobox.Options>
          </Combobox>

          <div className={styles.soFreshStoreSelectionBtnContainer}>
            <button
              className={`${styles.soFreshStoreSelectionBtn} ${
                selectedOption ? styles.btnActive : styles.btnInActive
              }`}
              disabled={!selectedOption}
            >
              Proceed
            </button>
          </div>
        </form>
      )}
    </Modal>
  );
};

export default SelectStoreModal;
