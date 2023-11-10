import bubble from "../../../../assests/images/AboutPage/bubble.svg";

const SofreshWay = () => {
  return (
    <section className="bg-[#FFFAF4] px-[20px] pt-[90px] pb-[150px]">
      <div className="container">
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div className="text-center">
            <img src={bubble} alt="bubble" className="mx-auto" />
            <h6
              style={{ marginTop: "-171px" }}
              className="text-[#FD9F28] font-[600] text-[20px] leading-[28px]"
            >
              Doing things the
              <br />
              right way
              <br />
              every time
            </h6>
          </div>
          <div className="mt-10">
            <h2 className="text-[#FD9F28] font-[600] text-[40px] leading-[48px]">
              <span className="text-[#041D05]">The</span> Sofresh Way
            </h2>
            <p className="text-[#041D05] font-[400] text-[16px] leading-[29px] mt-6">
              The ‘So Fresh Way’ establishes a common understanding for us and
              our stakeholders to consistently achieve results the right way
              every time.
            </p>
          </div>
        </div>
      </div>
    </section>
  );
};

export default SofreshWay;
